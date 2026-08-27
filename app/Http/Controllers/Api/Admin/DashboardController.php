<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Project;
use App\Models\Article;
use App\Models\ServiceRequest;
use App\Models\Message;
use App\Models\YouTubeVideo; // Wajib di-import

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Total Data (KARTU)
        $totalProjects = Project::count();
        $totalArticles = Article::count();
        $totalRequests = ServiceRequest::count();
        $totalMessages = Message::count();
        $totalVideos   = YouTubeVideo::count(); // Tambahan untuk YouTube

        // 2. Data Status Pesanan (CHART BAR)
        $statusCounts = ServiceRequest::selectRaw('status, count(*) as total')
                            ->groupBy('status')
                            ->pluck('total', 'status');

        $requestStatusData = [
            ['name' => 'Pending', 'total' => $statusCounts['pending'] ?? 0],
            ['name' => 'Reviewed', 'total' => $statusCounts['reviewed'] ?? 0],
            ['name' => 'Accepted', 'total' => $statusCounts['accepted'] ?? 0],
            ['name' => 'Completed', 'total' => $statusCounts['completed'] ?? 0],
        ];

        // 3. Data Tren Aktivitas 6 Bulan Terakhir (CHART AREA REAL-TIME)
        $activityData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            
            $pesananBulanIni = ServiceRequest::whereYear('created_at', $date->year)
                                             ->whereMonth('created_at', $date->month)
                                             ->count();

            $activityData[] = [
                'name' => $date->translatedFormat('M'),
                'pesanan' => $pesananBulanIni,
            ];
        }

        // 4. Data Artikel Paling Populer (Tabel/Daftar)
        $topArticles = Article::orderBy('views_count', 'desc') // Pastikan nama kolom views benar (views atau views_count)
                              ->take(4)
                              ->get(['id', 'title', 'views_count', 'category', 'status']);

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'total_projects' => $totalProjects,
                    'total_articles' => $totalArticles,
                    'total_requests' => $totalRequests,
                    'total_messages' => $totalMessages,
                    'total_videos'   => $totalVideos, // Dikirim ke React
                ],
                'charts' => [
                    'request_status' => $requestStatusData,
                    'activity_trend' => $activityData,
                ],
                'top_articles' => $topArticles
            ]
        ]);
    }
}