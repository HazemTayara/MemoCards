<?php
namespace App\Services;
use GuzzleHttp\Client;
use Log;

class YoutubeService
{
    protected $apiKey;
    protected $client;

    public function __construct()
    {
        $this->apiKey = config('services.youtube.key');
        $this->client = new Client();
    }

    public function searchVideosWithSubtitles(string $query, string $language = 'en', int $maxResults = 10)
    {
        // Step 1: Search YouTube videos in the specified language
        $searchUrl = "https://www.googleapis.com/youtube/v3/search";
        $params = [
            'key' => 'AIzaSyDQqssQKpEz6hRl_Vx-UBXFTc55IvVdAI0',
            'q' => $query,
            'part' => 'snippet',
            'type' => 'video',
            'maxResults' => $maxResults,
            'relevanceLanguage' => $language, // Filters results by language
        ];

        $response = $this->client->get($searchUrl, ['query' => $params]);
        $searchResults = json_decode($response->getBody(), true);

        // Step 2: Check each video for subtitles
        $videosWithSubtitles = [];
        foreach ($searchResults['items'] as $item) {
            $videoId = $item['id']['videoId'];

            if ($this->hasSubtitles($videoId, $language)) {
                $videosWithSubtitles[] = [
                    'video_id' => $videoId,
                    'title' => $item['snippet']['title'],
                    'url' => 'https://www.youtube.com/watch?v=' . $videoId,
                    'thumbnail' => $item['snippet']['thumbnails']['default']['url'],
                    'duration' => $this->getVideoDuration($videoId),
                ];
            }
        }

        return $videosWithSubtitles;
    }

    public function hasSubtitles(string $videoId, string $language = 'en')
    {
        $url = "https://www.googleapis.com/youtube/v3/captions";
        $params = [
            'key' => 'AIzaSyDQqssQKpEz6hRl_Vx-UBXFTc55IvVdAI0',
            'part' => 'snippet',
            'videoId' => $videoId,
        ];

        try {
            $response = $this->client->get($url, ['query' => $params]);
            $data = json_decode($response->getBody(), true);

            // Check if subtitles exist in the specified language
            foreach ($data['items'] ?? [] as $caption) {
                if ($caption['snippet']['language'] === $language) {
                    return true;
                }
            }
            return false;
        } catch (\Exception $e) {
            return false; // No subtitles found
        }
    }

    public function getVideoDuration(string $videoId)
    {
        $url = "https://www.googleapis.com/youtube/v3/videos";
        $params = [
            'key' => 'AIzaSyDQqssQKpEz6hRl_Vx-UBXFTc55IvVdAI0',
            'part' => 'contentDetails',
            'id' => $videoId,
        ];

        $response = $this->client->get($url, ['query' => $params]);
        $data = json_decode($response->getBody(), true);

        $duration = $data['items'][0]['contentDetails']['duration'];
        return $this->convertISO8601ToMinutes($duration);
    }

    protected function convertISO8601ToMinutes(string $duration)
    {
        $interval = new \DateInterval($duration);
        return $interval->h * 60 + $interval->i;
    }
}