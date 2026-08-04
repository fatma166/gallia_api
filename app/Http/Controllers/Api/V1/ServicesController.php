<?php
namespace App\Http\Controllers\Api\V1;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class ServicesController extends ContentApiController {
    protected $model = Service::class;
    public function show(Request $request, $id) {
        $service = Service::where('id', $id)->orWhere('slug', $id)->firstOrFail();
        abort_unless($request->user() || $service->is_published, 404);
        return response()->json([
            'service' => $service,
            'features' => Schema::hasTable('service_features')
                ? DB::table('service_features')->where('service_id', $service->id)->orderBy('sort_order')->get()
                : [],
            'category' => Schema::hasTable('service_categories') && Schema::hasColumn('services', 'category_id')
                ? DB::table('service_categories')->where('id', $service->category_id)->first()
                : null,
        ]);
    }
}
