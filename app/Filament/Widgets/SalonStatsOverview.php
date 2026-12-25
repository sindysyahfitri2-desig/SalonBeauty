<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Booking;
use App\Models\Contact;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SalonStatsOverview extends BaseWidget
{
    /*
    |--------------------------------------------------------------------------
    | JUMLAH KOLOM CARD
    |--------------------------------------------------------------------------
    */

    protected function getColumns(): int
    {
        return 4;
    }


    /*
    |--------------------------------------------------------------------------
    | DATA STATISTIK
    |--------------------------------------------------------------------------
    */

    protected function getStats(): array
    {
        // Total User
        $totalUser = User::count();

        // Total Booking
        $totalBooking = Booking::count();

        // Booking Menunggu
        $bookingMenunggu = Booking::where(
            'status',
            'Menunggu'
        )->count();

        // Contact masuk 7 hari terakhir
        $contactMasuk = Contact::whereDate(
            'created_at',
            '>=',
            now()->subDays(7)
        )->count();


        return [

            /*
            |--------------------------------------------------------------------------
            | 1. TOTAL USER
            |--------------------------------------------------------------------------
            */

            Stat::make(
                'Total User',
                $totalUser
            )
                ->description('Pelanggan terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart([
                    3, 5, 4, 6, 7, 8, $totalUser
                ]),


            /*
            |--------------------------------------------------------------------------
            | 2. TOTAL BOOKING
            |--------------------------------------------------------------------------
            */

            Stat::make(
                'Total Booking',
                $totalBooking
            )
                ->description('Seluruh booking salon')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('success')
                ->chart([
                    2, 4, 3, 5, 6, 7, $totalBooking
                ]),


            /*
            |--------------------------------------------------------------------------
            | 3. BOOKING MENUNGGU
            |--------------------------------------------------------------------------
            */

            Stat::make(
                'Booking Menunggu',
                $bookingMenunggu
            )
                ->description('Menunggu konfirmasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([
                    1, 2, 3, 2, 4, 3, $bookingMenunggu
                ]),


            /*
            |--------------------------------------------------------------------------
            | 4. CONTACT MASUK
            |--------------------------------------------------------------------------
            */

            Stat::make(
                'Contact Masuk',
                $contactMasuk
            )
                ->description('Pesan 7 hari terakhir')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('danger')
                ->chart([
                    1, 2, 3, 2, 4, 3, $contactMasuk
                ]),
        ];
    }
}