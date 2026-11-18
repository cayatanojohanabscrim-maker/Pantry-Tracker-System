<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function createItem(array $data): Item
    {
        return DB::transaction(fn () => Item::create($data + ['created_by'=>auth()->id()]));
    }

    public function updateItem(Item $item, array $data): void
    {
        DB::transaction(function () use ($item, $data) {
            Item::lockForUpdate()->findOrFail($item->id)->update($data + ['updated_by'=>auth()->id()]);
        }, 3);
    }

    public function deleteItem(Item $item): bool
    {
        return DB::transaction(function () use ($item) {
            $item = Item::lockForUpdate()->findOrFail($item->id);
            return ! $item->donations()->exists() && $item->delete();
        }, 3);
    }

    public function createDonation(array $data): Donation
    {
        return DB::transaction(function () use ($data) {
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);
            $donation = Donation::create($data + ['created_by'=>auth()->id()]);
            $item->increment('quantity', $data['quantity']);
            return $donation->load(['donor', 'item']);
        });
    }

    public function updateDonation(Donation $donation, array $data): Donation
    {
        return DB::transaction(function () use ($donation, $data) {
            $donation = Donation::lockForUpdate()->findOrFail($donation->id);
            $ids = collect([$donation->item_id, (int) $data['item_id']])->unique()->sort()->values();
            $items = Item::withTrashed()->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $oldItem = $items[$donation->item_id];
            $newItem = $items[(int) $data['item_id']];
            if ($newItem->trashed()) {
                throw ValidationException::withMessages(['item_id'=>'Choose an available inventory item.']);
            }
            if ($oldItem->quantity < $donation->quantity) {
                throw ValidationException::withMessages(['quantity' => 'This edit cannot reverse the old donation because current stock is too low.']);
            }
            $oldItem->decrement('quantity', $donation->quantity);
            $newItem->increment('quantity', $data['quantity']);
            $donation->update($data);
            return $donation->fresh(['donor', 'item']);
        });
    }

    public function deleteDonation(Donation $donation): void
    {
        DB::transaction(function () use ($donation) {
            $donation = Donation::lockForUpdate()->findOrFail($donation->id);
            $item = Item::withTrashed()->lockForUpdate()->findOrFail($donation->item_id);
            if ($item->quantity < $donation->quantity) {
                throw ValidationException::withMessages(['donation' => 'Donation cannot be deleted because reversing it would make stock negative.']);
            }
            $item->decrement('quantity', $donation->quantity);
            $donation->delete();
        });
    }
}
