<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndexStock extends Model
{
    protected $table = 'index_stocks';

    protected $fillable = [
        'stock_from', 'priority', 'symbol', 'identifier', 'series',
        'timestamp', 'last_update_time', 'open', 'day_high', 'day_low',
        'last_price', 'previous_close', 'change_val', 'p_change', 'ffmc',
        'year_high', 'year_low', 'total_traded_volume', 'stock_ind_close_price',
        'total_traded_value', 'near_wkh', 'near_wkl', 'per_change_365d',
        'per_change_30d', 'date_365d_ago', 'date_30d_ago', 'chart_today_path',
        'chart_30d_path', 'chart_365d_path',

        'meta_company_name', 'meta_industry', 'meta_isin', 'meta_slb_isin',
        'meta_listing_date', 'meta_is_fno_sec', 'meta_is_ca_sec',
        'meta_is_slb_sec', 'meta_is_debt_sec', 'meta_is_suspended',
        'meta_is_etf_sec', 'meta_is_delisted', 'meta_is_municipal_bond',
        'meta_is_hybrid_symbol', 'meta_segment', 'meta_equity_time',
        'meta_preopen_time', 'meta_preopen_flag', 'meta_active_series',
        'meta_debt_series', 'meta_temp_suspended_series'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'last_update_time' => 'datetime',
        'meta_listing_date' => 'date',
        'meta_equity_time' => 'datetime',
        'meta_preopen_time' => 'datetime',
        'meta_active_series' => 'array',
        'meta_debt_series' => 'array',
        'meta_temp_suspended_series' => 'array'
    ];
}
