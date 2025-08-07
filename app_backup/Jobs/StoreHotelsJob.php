<?php

namespace App\Jobs;

use App\Models\Hotel;
use App\Services\GoGlobalApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class StoreHotelsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
     public function __construct($parameters)
    {
        $this->parameters = $parameters;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(GoGlobalApiService $goGlobalApiService)
    {
        $hotels = $goGlobalApiService->searchHotels($this->parameters);

        if ($hotels) {
            foreach ($hotels as $hotel) {
                Hotel::create($hotel);
            }
        }
    }
}
