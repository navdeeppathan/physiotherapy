<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_no',
        'bill_date',
        'billed_for_type',
        'doctor_id',
        'hospital_or_clinic_name',
        'practice_name',
        'practice_address',
        'practice_contact',
        'practice_email',
        'practice_gstin',
        'header_gstrn',
        'patient_name',
        'consultant_doctor_name',
        'age_gender',
        'contact',
        'place_of_supply',
        'address',
        'subtotal',
        'discount',
        'net_amount',
        'signatory_label',
        'signature_image',
        'stamp_image',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'bill_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * Convert net_amount into Indian Rupees words (e.g. "Indian Rupees Fourteen Thousand Only").
     */
    public function getAmountInWordsAttribute(): string
    {
        return self::numberToIndianWords((float) $this->net_amount);
    }

    public static function numberToIndianWords(float $amount): string
    {
        $amount = round(max(0, $amount), 2);
        $rupees = (int) floor($amount);
        $paise = (int) round(($amount - $rupees) * 100);

        $words = self::convertIntegerToIndianWords($rupees);
        $result = 'Indian Rupees ' . ($words !== '' ? $words : 'Zero');

        if ($paise > 0) {
            $result .= ' and ' . self::convertIntegerToIndianWords($paise) . ' Paise';
        }

        return $result . ' Only';
    }

    private static function convertIntegerToIndianWords(int $number): string
    {
        if ($number === 0) {
            return '';
        }

        $ones = [
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
            5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen',
            14 => 'Fourteen', 15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen',
            18 => 'Eighteen', 19 => 'Nineteen',
        ];
        $tens = [
            2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
            6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
        ];

        $twoDigits = function (int $n) use ($ones, $tens): string {
            if ($n === 0) {
                return '';
            }
            if ($n < 20) {
                return $ones[$n];
            }
            $t = intdiv($n, 10);
            $o = $n % 10;
            return trim($tens[$t] . ($o > 0 ? ' ' . $ones[$o] : ''));
        };

        $parts = [];

        $crore = intdiv($number, 10000000);
        $number %= 10000000;
        if ($crore > 0) {
            $parts[] = self::convertIntegerToIndianWords($crore) . ' Crore';
        }

        $lakh = intdiv($number, 100000);
        $number %= 100000;
        if ($lakh > 0) {
            $parts[] = $twoDigits($lakh) . ' Lakh';
        }

        $thousand = intdiv($number, 1000);
        $number %= 1000;
        if ($thousand > 0) {
            $parts[] = $twoDigits($thousand) . ' Thousand';
        }

        $hundred = intdiv($number, 100);
        $number %= 100;
        if ($hundred > 0) {
            $parts[] = $ones[$hundred] . ' Hundred';
        }

        if ($number > 0) {
            $parts[] = $twoDigits($number);
        }

        return implode(' ', array_filter($parts));
    }
}
