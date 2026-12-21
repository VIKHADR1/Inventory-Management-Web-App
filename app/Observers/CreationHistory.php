<?php

namespace App\Observers;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\HistoryEntry;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceTeam;

class CreationHistory
{
    public function created(Order|Customer|Product|Employee|ServiceTeam $record): void
    {
        if (!$record->user_id) {
            return;
        }

        $details = match (true) {
            $record instanceof Order => [
                'activity' => 'Order created',
                'order_id' => $record->id,
                'order_number' => $record->order_number,
                'service_date' => $record->order_date,
                'service_team_id' => $record->service_team_id,
                'handled_by_employee_id' => $record->handled_by_employee_id,
                'customer_id' => $record->customer_id,
                'customer_name' => $record->customer?->name,
                'address' => $record->customer?->address,
            ],
            $record instanceof Customer => [
                'activity' => 'Customer added',
                'customer_id' => $record->id,
                'customer_name' => $record->name,
                'address' => $record->address,
            ],
            $record instanceof Product => ['activity' => 'Product added', 'subject' => $record->name],
            $record instanceof Employee => [
                'activity' => 'Employee added',
                'subject' => trim($record->first_name.' '.$record->last_name),
            ],
            $record instanceof ServiceTeam => ['activity' => 'Service team added', 'subject' => $record->name],
        };

        HistoryEntry::create($details + ['service_date' => $record->created_at]);
    }
}
