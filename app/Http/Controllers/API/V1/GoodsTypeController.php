<?php
// ── GoodsTypeController.php ─────────────────────────────────────────────────
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\GoodsType;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class GoodsTypeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('search') ?? $request->input('q');

        $query = GoodsType::query();
        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('code', 'like', "%{$q}%");
            });
        }

        return ApiResponse::data($query->orderBy('name')->get());
    }
}
