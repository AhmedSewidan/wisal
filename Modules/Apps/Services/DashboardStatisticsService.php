<?php

namespace Modules\Apps\Services;

use Modules\Catalog\Entities\ClientRequest;
use Modules\Catalog\Entities\Message;
use Modules\Catalog\Enums\ClientRequestStatus;
use Modules\Courses\Entities\ClientCourse;
use Modules\Courses\Entities\Course;
use Modules\Doctors\Entities\Doctor;
use Modules\User\Entities\Client;
use Modules\User\Entities\Profile;
use Modules\User\Entities\Subscription;
use Modules\User\Entities\User;

class DashboardStatisticsService 
{
    /**
     * Build a query with optional filters.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filters
     * @param string $createdAtColumn
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function buildQuery($query, array $filters = [], string $createdAtColumn = 'created_at')
    {
        if ($filters) {
            $query
                ->when(
                    isset($filters['start_date']),
                    fn($q) => $q->where($createdAtColumn, '>=', $filters['start_date'])
                )
                ->when(
                    isset($filters['end_date']),
                    fn($q) => $q->where($createdAtColumn, '<=', $filters['end_date'])
                );
        }

        return $query;
    }

    /**
     * Get general statistics.
     *
     * @param array $filters
     * @return array
     */
    public function getGeneralStats(array $filters = []): array
    {
        $males  = $this->buildQuery(Profile::query(), $filters)
            ->where('gender', 'male')
            ->count();
        $females  = $this->buildQuery(Profile::query(), $filters)
            ->where('gender', 'female')
            ->count();
        $subscriptions    = $this->buildQuery(Subscription::query(), $filters)->count();
        $messages     = $this->buildQuery(Message::query(), $filters)->count();

        return [
            'males'  => $males,
            'females' => $females,
            'subscriptions' => $subscriptions,
            'messages' => $messages
        ];
    }

    /**
     * Get monthly client course statistics.
     *
     * @param int|null $year
     * @return array
     */
    public function getRequests(array $filters = []): array
    {
        $statusCounts = $this->buildQuery(ClientRequest::query(), $filters)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    
        $statusClass = ClientRequestStatus::class;
        $cases = $statusClass::cases();
        $result = [];
    
        foreach ($cases as $status) {
            $result[] = [
                'color' => $statusClass::backgroundColor($status),
                'label' => $statusClass::label($status),
                'count' => $statusCounts[$status->value] ?? 0,
            ];
        }
    
        return $result;
    }

    /**
     * Get the most selling courses.
     *
     * @param array $filters
     * @param int $limit
     * @return \Illuminate\Support\Collection
     */
    public function getMostSellingCourses(array $filters = [], int $limit = 4)
    {
        return [];
        // return $this->buildQuery(Course::query(), $filters, 'client_course.created_at')
        //     ->select('courses.title')
        //     ->join('client_course', 'courses.id', '=', 'client_course.course_id')
        //     ->selectRaw('COUNT(client_course.course_id) as sales_count')
        //     ->groupBy('courses.id')
        //     ->orderByDesc('sales_count')
        //     ->limit($limit)
        //     ->get()
        //     ->mapWithKeys(function ($course) {
        //         return [(string) $course->title => (string) $course->sales_count];
        //     });
    }
}