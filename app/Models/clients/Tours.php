<?php

namespace App\Models\clients;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Tours extends Model
{
    use HasFactory;

    protected $table = 'tour';   // bảng đúng trong DB
    protected $primaryKey = 'tourId';
    public $timestamps = false;

    // Lấy tất cả tours
    public function getAllTours($perPage = 9)
    {
        $allTours = DB::table($this->table)
            ->where('availability', 1)
            ->paginate($perPage);

        foreach ($allTours as $tour) {
            $tour->images = DB::table('images')
                ->where('tourId', $tour->tourId)
                ->pluck('imageURL'); // cột trong DB là imageURL
            $tour->rating = $this->reviewStats($tour->tourId)->averageRating ?? 0;
        }

        return $allTours;
    }

    // Lấy chi tiết tour
    public function getTourDetail($id)
    {
        $getTourDetail = DB::table($this->table)
            ->where('tourId', $id)
            ->first();

        if ($getTourDetail) {
            $getTourDetail->images = DB::table('images')
                ->where('tourId', $getTourDetail->tourId)
                ->limit(5)
                ->pluck('imageURL');
        }

        return $getTourDetail;
    }

    // Lấy khu vực đến Bắc - Trung - Nam
    function getDomain()
    {
        return DB::table($this->table)
            ->select('destination', DB::raw('COUNT(*) as count'))
            ->where('availability', 1)
            ->whereIn('destination', ['Bắc', 'Trung', 'Nam'])
            ->groupBy('destination')
            ->get();
    }

    // Filter tours
    public function filterTours($filters = [], $sorting = null, $perPage = null)
    {
        $getTours = DB::table($this->table)
            ->leftJoin('reviews', 'tour.tourId', '=', 'reviews.tourId')
            ->select(
                'tour.tourId',
                'tour.title',
                'tour.description',
                'tour.priceAdult',
                'tour.priceChild',
                'tour.destination',
                'tour.quantity',
                DB::raw('AVG(reviews.rating) as averageRating')
            )
            ->where('availability', 1)
            ->groupBy(
                'tour.tourId',
                'tour.title',
                'tour.description',
                'tour.priceAdult',
                'tour.priceChild',
                'tour.destination',
                'tour.quantity'
            );

        if (!empty($filters)) {
            foreach ($filters as $filter) {
                if ($filter[0] !== 'averageRating') {
                    $getTours = $getTours->where($filter[0], $filter[1], $filter[2]);
                }
            }
            foreach ($filters as $filter) {
                if ($filter[0] === 'averageRating') {
                    $getTours = $getTours->having('averageRating', $filter[1], $filter[2]);
                }
            }
        }

        if (!empty($sorting)) {
            $getTours = $getTours->orderBy($sorting[0], $sorting[1]);
        }

        $tours = $getTours->get();

        foreach ($tours as $tour) {
            $tour->images = DB::table('images')
                ->where('tourId', $tour->tourId)
                ->pluck('imageURL');
            $tour->rating = $this->reviewStats($tour->tourId)->averageRating ?? 0;
        }

        return $tours;
    }

    public function updateTours($tourId, $data)
    {
        return DB::table($this->table)
            ->where('tourId', $tourId)
            ->update($data);
    }

    // Lấy detail tour đã đặt
    public function tourBooked($bookingId, $checkoutId)
    {
        return DB::table($this->table)
            ->join('booking', 'tour.tourId', '=', 'booking.tourId')
            ->join('checkout', 'booking.bookingId', '=', 'checkout.bookingId')
            ->where('booking.bookingId', $bookingId)
            ->where('checkout.checkoutId', $checkoutId)
            ->first();
    }

    // Tạo đánh giá
    public function createReviews($data)
    {
        return DB::table('reviews')->insert($data);
    }

    // Lấy danh sách review
    public function getReviews($id)
    {
        return DB::table('reviews')
            ->join('users', 'users.userId', '=', 'reviews.userId')
            ->where('tourId', $id)
            ->orderBy('reviews.timestamp', 'desc')
            ->take(3)
            ->get();
    }

    // Thống kê review
    public function reviewStats($id)
    {
        return DB::table('reviews')
            ->where('tourId', $id)
            ->selectRaw('AVG(rating) as averageRating, COUNT(*) as reviewCount')
            ->first();
    }

    // Kiểm tra review
    public function checkReviewExist($tourId, $userId)
    {
        return DB::table('reviews')
            ->where('tourId', $tourId)
            ->where('userId', $userId)
            ->exists();
    }

    // Search
    public function searchTours($data)
    {
        $tours = DB::table($this->table);

        if (!empty($data['destination'])) {
            $tours->where('destination', 'LIKE', '%' . $data['destination'] . '%');
        }
        if (!empty($data['startDate'])) {
            $tours->whereDate('startDate', '>=', $data['startDate']);
        }
        if (!empty($data['endDate'])) {
            $tours->whereDate('endDate', '<=', $data['endDate']);
        }
        if (!empty($data['keyword'])) {
            $tours->where(function ($query) use ($data) {
                $query->where('title', 'LIKE', '%' . $data['keyword'] . '%')
                    ->orWhere('description', 'LIKE', '%' . $data['keyword'] . '%')
                    ->orWhere('destination', 'LIKE', '%' . $data['keyword'] . '%');
            });
        }

        $tours = $tours->where('availability', 1)->limit(12)->get();

        foreach ($tours as $tour) {
            $tour->images = DB::table('images')
                ->where('tourId', $tour->tourId)
                ->pluck('imageURL');
            $tour->rating = $this->reviewStats($tour->tourId)->averageRating ?? 0;
        }

        return $tours;
    }

    // Gợi ý theo id
    public function toursRecommendation($ids)
    {
        if (empty($ids)) return collect();

        $toursRecom = DB::table($this->table)
            ->where('availability', 1)
            ->whereIn('tourId', $ids)
            ->orderByRaw("FIELD(tourId, " . implode(',', array_map('intval', $ids)) . ")")
            ->get();

        foreach ($toursRecom as $tour) {
            $tour->images = DB::table('images')
                ->where('tourId', $tour->tourId)
                ->pluck('imageURL');
            $tour->rating = $this->reviewStats($tour->tourId)->averageRating ?? 0;
        }

        return $toursRecom;
    }

    // Tour phổ biến
    public function toursPopular($quantity)
    {
        $toursPopular = DB::table('booking')
            ->select(
                'tour.tourId',
                'tour.title',
                'tour.description',
                'tour.priceAdult',
                'tour.priceChild',
                'tour.destination',
                'tour.quantity',
                DB::raw('COUNT(booking.tourId) as totalBookings')
            )
            ->join('tour', 'booking.tourId', '=', 'tour.tourId') // Sửa lại: bảng là tour
            ->where('booking.bookingStatus', 'f')
            ->groupBy(
                'tour.tourId',
                'tour.title',
                'tour.description',
                'tour.priceAdult',
                'tour.priceChild',
                'tour.destination',
                'tour.quantity'
            )
            ->orderBy('totalBookings', 'DESC')
            ->take($quantity)
            ->get();

        foreach ($toursPopular as $tour) {
            $tour->images = DB::table('images')
                ->where('tourId', $tour->tourId)
                ->pluck('imageURL');
            $tour->rating = $this->reviewStats($tour->tourId)->averageRating ?? 0;
        }

        return $toursPopular;
    }

    // Search theo id
    public function toursSearch($ids)
    {
        if (empty($ids)) return collect();

        $tourSearch = DB::table($this->table)
            ->where('availability', 1)
            ->whereIn('tourId', $ids)
            ->orderByRaw("FIELD(tourId, " . implode(',', array_map('intval', $ids)) . ")")
            ->get();

        foreach ($tourSearch as $tour) {
            $tour->images = DB::table('images')
                ->where('tourId', $tour->tourId)
                ->pluck('imageURL');
            $tour->rating = $this->reviewStats($tour->tourId)->averageRating ?? 0;
        }

        return $tourSearch;
    }
}
