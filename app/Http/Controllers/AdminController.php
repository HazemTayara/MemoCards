<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Lang;
use Storage;
use App\Models\Language;
use Illuminate\Support\Facades\DB;


class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function profile()
    {
        $admin = Auth::user();
        $totalVideos = Material::where('type', 'video')->where('user_id', $admin->id)->count();
        $totalDecks = Material::where('type', 'deck')->where('user_id', $admin->id)->count();
        $totalArticles = Material::where('type', 'article')->where('user_id', $admin->id)->count();

        return view('admin.profile', compact('totalVideos', 'totalDecks', 'totalArticles'));
    }

    public function details($id)
    {
        $admin = User::with('spokenLanguages')->findOrFail($id);

        // Get material counts for spoken languages (from language_user table)
        $spokenLanguageStats = DB::table('languages')
            ->join('language_user', 'languages.id', '=', 'language_user.language_id')
            ->leftJoin('materials', function ($join) use ($id) {
                $join->on('languages.id', '=', 'materials.flanguage_id')
                    ->where('materials.user_id', $id);
            })
            ->where('language_user.user_id', $id)
            ->selectRaw('
            languages.id,
            languages.name,
            languages.image,
            languages.code,
            COUNT(materials.id) as total_materials,
            SUM(CASE WHEN materials.type = "video" THEN 1 ELSE 0 END) as videos_count,
            SUM(CASE WHEN materials.type = "deck" THEN 1 ELSE 0 END) as decks_count,
            SUM(CASE WHEN materials.type = "article" THEN 1 ELSE 0 END) as articles_count
        ')
            ->groupBy('languages.id', 'languages.name', 'languages.code', 'languages.image')
            ->get();

        // Get material counts for primary language
        $primaryLanguageStats = DB::table('languages')
            ->leftJoin('materials', function ($join) use ($id, $admin) {
                $join->on('languages.id', '=', 'materials.flanguage_id')
                    ->where('materials.user_id', $id);
            })
            ->where('languages.id', $admin->language_id) // Assuming you have this column
            ->selectRaw('
            languages.id,
            languages.name,
            languages.image,
            languages.code,
            COUNT(materials.id) as total_materials,
            SUM(CASE WHEN materials.type = "video" THEN 1 ELSE 0 END) as videos_count,
            SUM(CASE WHEN materials.type = "deck" THEN 1 ELSE 0 END) as decks_count,
            SUM(CASE WHEN materials.type = "article" THEN 1 ELSE 0 END) as articles_count
        ')
            ->groupBy('languages.id', 'languages.name', 'languages.code', 'languages.image')
            ->first();

        // Combine both results
        $languageStats = $spokenLanguageStats;

        // Add primary language if it exists and not already in spoken languages
        if ($primaryLanguageStats && !$languageStats->contains('id', $primaryLanguageStats->id)) {
            $languageStats->push($primaryLanguageStats);
        }

        // Get overall totals
        $totalMaterials = $admin->materials()->count();
        $totalVideos = $admin->materials()->where('type', 'video')->count();
        $totalDecks = $admin->materials()->where('type', 'deck')->count();
        $totalArticles = $admin->materials()->where('type', 'article')->count();

        return view('admin.admin-details', compact(
            'admin',
            'languageStats',
            'totalMaterials',
            'totalVideos',
            'totalDecks',
            'totalArticles'
        ));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|different:current_password',
            'new_password_confirmation' => 'nullable|same:new_password'
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($user->photo) {
                Storage::delete('public/' . $user->photo);
            }

            $path = $request->file('photo')->store('profile-photos', 'public');
            $user->photo = $path;
        }

        // Update password if provided
        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'The current password is incorrect']);
            }

            $user->password = Hash::make(value: $request->new_password);
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }

    public function index()
    {
        $admins = User::whereIn('role', ['admin', 'super-admin'])
            ->where('email', '!=', Auth::user()->email)
            ->with('spokenLanguages')
            ->paginate(15);
        $languages = Language::all();
        return view('admin.admins', compact('admins', 'languages'));
    }

    public function create()
    {
        $languages = Language::all();
        return view('admin.add-admin', compact('languages'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'language_id' => 'required|exists:languages,id',
                'spoken_languages' => 'required|json'
            ]);

            // Create the user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt('password'),
                'language_id' => $validated['language_id']
            ]);

            // Attach spoken languages
            $spokenLanguages = json_decode($validated['spoken_languages']);

            // Filter out the mother language just in case
            // $spokenLanguages = array_filter($spokenLanguages, function ($id) use ($validated) {
            //     return $id != $validated['language_id'];
            // });

            $user->spokenLanguages()->attach($spokenLanguages);

            return redirect()->route('admins')
                ->with('success', 'Admin created successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            \Log::error('Admin creation failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to create admin. Please try again.')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $admin = User::findOrFail($id);

            // Prevent users from deleting themselves
            if ($admin->id === auth()->id()) {
                return redirect()->back()->with('error', 'You cannot delete your own account.');
            }

            // Prevent non-super-admins from deleting admins
            if (auth()->user()->role !== 'super-admin') {
                return redirect()->back()->with('error', 'Unauthorized action.');
            }

            $admin->delete(); // This will soft delete the user

            return redirect()->route('admins')->with('success', 'Admin deleted successfully.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error deleting admin: ' . $e->getMessage());
        }
    }

    /**
     * If you need to restore soft deleted users later
     */
    public function restore($id)
    {
        $admin = User::withTrashed()->findOrFail($id);
        $admin->restore();

        return redirect()->back()->with('success', 'Admin restored successfully.');
    }

    /**
     * If you need to permanently delete users (force delete)
     */
    public function forceDelete($id)
    {
        $admin = User::withTrashed()->findOrFail($id);
        $admin->forceDelete();

        return redirect()->back()->with('success', 'Admin permanently deleted.');
    }

    public function languageMaterials($adminId, $languageId, Request $request)
    {
        $user = User::find($adminId);
        $language = Language::find($languageId);

        // Base query
        $query = Material::where('user_id', $adminId)->where('flanguage_id', $languageId);

        // Apply search filter
        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Apply language filter
        if ($request->has('language') && !empty($request->language)) {
            $query->where(function ($q) use ($request) {
                $q->where('flanguage_id', $request->language)
                    ->orWhere('mlanguage_id', $request->language);
            });
        }

        // Apply duration filter
        if ($request->has('min_duration') && $request->has('max_duration') && !empty($request->min_duration) && !empty($request->max_duration)) {
            $query->whereBetween('duration', [$request->min_duration * 60, $request->max_duration * 60]);
        }

        // Apply rating filter
        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rate', '>=', $request->rating);
        }

        // Apply level filter
        if ($request->has('level') && !empty($request->level)) {
            $query->where('level', $request->level);
        }

        // Apply level filter
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // Paginate results (increase per page for better infinite scroll experience)
        $materials = $query->orderBy('created_at', 'desc')
            ->paginate(12) // Increased from 2 to 12 for better infinite scroll
            ->appends($request->query());

        // Check if it's an AJAX request for infinite scroll
        if ($request->ajax()) {
            $view = view('admin.partials.language-materials_list', compact('materials'))->render();

            return response()->json([
                'html' => $view,
                'last_page' => $materials->lastPage(),
                'current_page' => $materials->currentPage(),
                'next_page_url' => $materials->nextPageUrl()
            ]);
        }
        $adminName = $user->name;
        $languageName = $language->name;
        return view('admin.language-materials', compact('materials', 'adminId', 'languageId', 'adminName', 'languageName'));
    }
}
