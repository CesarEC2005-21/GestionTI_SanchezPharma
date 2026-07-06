<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesExport implements FromQuery, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    // public function collection()
    // {
    //     return Order::all();
    // }

    protected $year;
    protected $month;
    protected $day;
    protected $customer;

    public function __construct($year = null, $month = null, $day = null, $customer = null)
    {
        $this->year = $year;
        $this->month = $month;
        $this->day = $day;
        $this->customer = $customer;
    }

    public function query()
    {
        $query = Order::with(['user', 'pago'])
            ->where('estado', 'completado')
            ->orderBy('fecha_completado', 'desc');

        if ($this->year) {
            $query->whereYear('fecha_completado', $this->year);
        }

        if ($this->month) {
            $query->whereMonth('fecha_completado', $this->month);
        }

        if ($this->day) {
            $query->whereDay('fecha_completado', $this->day);
        }

        if ($this->customer) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->customer . '%');
            });
        }
        return $query;
    }

    public function headings(): array
    {
        return [
            'N° Orden',
            'Fecha',
            'Cliente',
            'Método Pago',
            'Monto Total',
            'Estado'
        ];
    }

    public function map($order): array
    {
        return [
            $order->id,
            optional($order->fecha_completado)->format('d/m/Y H:i'),
            $order->user->name,
            ucfirst($order->pago->metodo_pago),
            $order->total,
            ucfirst($order->estado)
        ];
    }
}
