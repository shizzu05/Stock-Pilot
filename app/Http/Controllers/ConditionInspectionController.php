<?php

namespace App\Http\Controllers;

use App\Models\ConditionInspection;
use App\Models\Item;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConditionInspectionController extends Controller
{
    public function create(Item $item)
    {
        return view('inspections.create', compact('item'));
    }

    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'inspection_date'  => 'required|date',
            'condition_result' => 'required|in:good,fair,damaged,lost,under_maintenance,unavailable',
            'notes'            => 'nullable|string',
        ]);

        $triggersChange = in_array($data['condition_result'], ['damaged', 'lost', 'under_maintenance', 'unavailable']);

        DB::transaction(function () use ($item, $data, $triggersChange) {
            $inspection = ConditionInspection::create([
                'item_id'               => $item->id,
                'inspected_by'          => auth()->id(),
                'inspection_date'       => $data['inspection_date'],
                'condition_result'      => $data['condition_result'],
                'notes'                 => $data['notes'],
                'triggers_status_change'=> $triggersChange,
            ]);

            // Auto-update item status
            if ($triggersChange) {
                $newStatus = match ($data['condition_result']) {
                    'damaged'           => 'under_maintenance',
                    'lost'              => 'lost',
                    'under_maintenance' => 'under_maintenance',
                    'unavailable'       => 'unavailable',
                    default             => $item->status,
                };
                $oldStatus = $item->status;
                $item->update(['status' => $newStatus]);

                AuditLog::record('item.status_changed', $item,
                    ['status' => $oldStatus], ['status' => $newStatus, 'reason' => 'inspection']);
            }

            AuditLog::record('inspection.recorded', $inspection, [], $inspection->toArray());
        });

        return redirect()->route('items.show', $item)
                         ->with('success', 'Inspection recorded.' . ($triggersChange ? ' Item status updated automatically.' : ''));
    }
}
