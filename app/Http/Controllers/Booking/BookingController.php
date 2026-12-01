<?php

namespace App\Http\Controllers\Booking;

use App\Exceptions\BookingFailedException;
use App\Exceptions\InsuffecientSeatsCountException;
use App\Http\Controllers\BaseApiController;
use App\Http\Requests\Booking\BookingRequest;
use App\Models\Event;
use App\Services\BookingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class BookingController extends BaseApiController
{
    public function __construct(protected BookingService $bookingService) {}
    /**
     * Handle the incoming request.
     */
    public function __invoke(BookingRequest $request)
    {
        $data = $request->validated();
        try {
            $booking = DB::transaction(function () use ($data) {
                $event = Event::lockForUpdate()->findOrFail($data['event_id']);
                if ($event->remaining_seats < $data['seats_count']) {
                    throw new InsuffecientSeatsCountException();
                }
                $booking = $this->bookingService->createBooking($event, $data);
                $event->update(['remaining_seats' => $event->remaining_seats - $booking->seats_count]);
                return $booking;
            });
            return $this->success(
                message: 'Booked successfully, your booking will wait for 10 mintues starting from now untill you pay',
                code: Response::HTTP_CREATED,
                data: ['booking' => $booking]
            );
        } catch (BookingFailedException | InsuffecientSeatsCountException $e) {
            return $this->error(message: $e->getMessage(), code: Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
}
