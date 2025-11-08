<?php

namespace Modules\Settings\Http\Controllers;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\Request;
use Modules\Settings\Models\Company;
use Modules\Settings\Models\Currency;
use Modules\Settings\Models\TaxRate;
use Modules\Settings\Models\BrandingSetting;
use Illuminate\Support\Facades\DB;

class SettingsController extends BaseApiController
{
    /**
     * Get all settings
     */
    public function index()
    {
        $settings = [
            'company' => Company::first(),
            'currencies' => Currency::all(),
            'default_currency' => Currency::where('is_default', true)->first(),
            'tax_rates' => TaxRate::where('is_active', true)->get(),
            'branding' => BrandingSetting::first(),
        ];

        return $this->successResponse($settings);
    }

    /**
     * Update company settings
     */
    public function updateCompany(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:50',
            'logo' => 'nullable|string',
        ]);

        $company = Company::firstOrNew([]);
        $company->fill($validated);
        $company->save();

        return $this->successResponse($company, 'Company settings updated successfully');
    }

    /**
     * Get currencies
     */
    public function currencies()
    {
        $currencies = Currency::all();
        return $this->successResponse($currencies);
    }

    /**
     * Create currency
     */
    public function createCurrency(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|size:3|unique:currencies,code',
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:10',
            'exchange_rate' => 'required|numeric|min:0',
            'is_default' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            if ($validated['is_default'] ?? false) {
                Currency::where('is_default', true)->update(['is_default' => false]);
            }

            $currency = Currency::create($validated);
            DB::commit();

            return $this->successResponse($currency, 'Currency created successfully', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Update currency
     */
    public function updateCurrency(Request $request, $id)
    {
        $currency = Currency::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|required|string|size:3|unique:currencies,code,' . $id,
            'name' => 'sometimes|required|string|max:255',
            'symbol' => 'sometimes|required|string|max:10',
            'exchange_rate' => 'sometimes|required|numeric|min:0',
            'is_default' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            if ($validated['is_default'] ?? false) {
                Currency::where('is_default', true)->where('id', '!=', $id)->update(['is_default' => false]);
            }

            $currency->update($validated);
            DB::commit();

            return $this->successResponse($currency, 'Currency updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 400);
        }
    }

    /**
     * Get tax rates
     */
    public function taxRates()
    {
        $taxRates = TaxRate::all();
        return $this->successResponse($taxRates);
    }

    /**
     * Create tax rate
     */
    public function createTaxRate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'rate' => 'required|numeric|min:0',
            'type' => 'required|in:percentage,fixed',
            'is_active' => 'boolean',
        ]);

        $taxRate = TaxRate::create($validated);
        return $this->successResponse($taxRate, 'Tax rate created successfully', 201);
    }

    /**
     * Update tax rate
     */
    public function updateTaxRate(Request $request, $id)
    {
        $taxRate = TaxRate::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'rate' => 'sometimes|required|numeric|min:0',
            'type' => 'sometimes|required|in:percentage,fixed',
            'is_active' => 'boolean',
        ]);

        $taxRate->update($validated);
        return $this->successResponse($taxRate, 'Tax rate updated successfully');
    }

    /**
     * Update branding settings
     */
    public function updateBranding(Request $request)
    {
        $validated = $request->validate([
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'logo' => 'nullable|string',
            'favicon' => 'nullable|string',
        ]);

        $branding = BrandingSetting::firstOrNew([]);
        $branding->fill($validated);
        $branding->save();

        return $this->successResponse($branding, 'Branding settings updated successfully');
    }
}
