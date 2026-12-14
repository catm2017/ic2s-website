<?php

namespace App\Filament\Resources\CommitteeMembers\Pages;

use App\Filament\Resources\CommitteeMembers\CommitteeMemberResource;
use App\Models\CommitteeMember;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommitteeMembers extends ListRecords
{
    protected static string $resource = CommitteeMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    /** One tab per committee, so each list can be reordered by drag and drop. */
    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('All')];

        foreach (CommitteeMember::COMMITTEES as $key => $label) {
            $tabs[$key] = Tab::make($label)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('committee', $key))
                ->badge(CommitteeMember::where('committee', $key)->count());
        }

        return $tabs;
    }

    public function getDefaultActiveTab(): string|int|null
    {
        return 'senior';
    }
}
