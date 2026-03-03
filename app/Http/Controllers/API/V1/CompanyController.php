<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Companies\StoreCompanyRequest;
use App\Http\Requests\Api\V1\Companies\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use App\Services\CompanyService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct(private readonly CompanyService $service)
    {
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'q',
            'center_id',
            'is_government',
            'is_active',
            'per_page',
        ]);

        $paginator = $this->service->paginate($filters);

        return ApiResponse::paginated(
            $paginator,
            CompanyResource::collection($paginator->items())
        );
    }

    public function store(StoreCompanyRequest $request)
    {
        $centerIdFromContext = $request->attributes->get('center_id');
        $centerId = is_numeric($centerIdFromContext) ? (int) $centerIdFromContext : null;

        $company = $this->service->create($request->validated(), $centerId);

        return ApiResponse::created(
            new CompanyResource($company),
            ['message' => 'Company created']
        );
    }

    public function show(Company $company)
    {
        return ApiResponse::data(
            new CompanyResource($this->service->findOrFail($company))
        );
    }

    public function update(UpdateCompanyRequest $request, Company $company)
    {
        $centerIdFromContext = $request->attributes->get('center_id');
        $centerId = is_numeric($centerIdFromContext) ? (int) $centerIdFromContext : null;

        $company = $this->service->update($company, $request->validated(), $centerId);

        return ApiResponse::data(
            new CompanyResource($company),
            ['message' => 'Company updated']
        );
    }

    public function destroy(Company $company)
    {
        $this->service->delete($company);

        return ApiResponse::message('Company deleted');
    }
}
