<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Finance extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'amount',
        'date',
        'category',
        'description',
        'order_id',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date',
    ];

    /**
     * Relationship: Finance belongs to Order (optional)
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relationship: Finance created by User
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get total income for a period
     * 
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return float
     */
    public static function getTotalIncome($startDate, $endDate)
    {
        return self::where('type', 'income')
                   ->whereBetween('date', [$startDate, $endDate])
                   ->sum('amount');
    }

    /**
     * Get total expense for a period
     * 
     * @param Carbon $startDate
     * @param Carbon $endDate
     * @return float
     */
    public static function getTotalExpense($startDate, $endDate)
    {
        return self::where('type', 'expense')
                   ->whereBetween('date', [$startDate, $endDate])
                   ->sum('amount');
    }

    /**
     * Get monthly income for current month
     * 
     * @return float
     */
    public static function getCurrentMonthIncome()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        return self::getTotalIncome($startOfMonth, $endOfMonth);
    }

    /**
     * Get monthly target percentage
     * 
     * @return float
     */
    public static function getMonthlyTargetPercentage()
    {
        $currentIncome = self::getCurrentMonthIncome();
        $targetIncome = ShopSetting::get('monthly_target_income', 10000000);

        if ($targetIncome == 0) {
            return 0;
        }

        return round(($currentIncome / $targetIncome) * 100, 2);
    }

    /**
     * Scope: Income only
     */
    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    /**
     * Scope: Expense only
     */
    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }
}
