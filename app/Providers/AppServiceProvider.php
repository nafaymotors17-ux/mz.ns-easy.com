<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\Container;
use App\Models\House;
use App\Models\Master;
use App\Models\User;
use App\Models\Inv;
use App\Models\Rcpt;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Carbon;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $mastersCount = Master::count();
        $housesCount = House::count();
        $containersCount = Container::count();
        $mastersFutureETACount = Master::where('eta', '>', now())->count();
        $housesRelatedToMastersFutureETACount = House::whereIn(
            'master',
            Master::where('eta', '>', now())->pluck('id')
        )->count();
        
        $containersRelatedToMastersFutureETACount = Container::whereIn(
            'master',
            Master::where('eta', '>', now())->pluck('id')
        )->count();
         $housesReleasedClearCount = House::where('rtype', 'Release-Clear')->count();
         $release_pending = House::where('rtype', 'Pending')->count();
         $release_approval = House::where('rtype', 'Release-Approval')->count();
         $release_clear = House::where('rtype', 'Release-Clear')->count();

        // Share the counts with all views
        View::share('mastersCount', $mastersCount);
        View::share('housesCount', $housesCount);
        View::share('containersCount', $containersCount);
        View::share('mastersFutureETACount', $mastersFutureETACount);
        View::share('housesRelatedToMastersFutureETACount', $housesRelatedToMastersFutureETACount);
        View::share('containersRelatedToMastersFutureETACount', $containersRelatedToMastersFutureETACount);
        View::share('release_pending', $release_pending);
        View::share('release_approval', $release_approval);
        View::share('release_clear', $release_clear);
    }
}
