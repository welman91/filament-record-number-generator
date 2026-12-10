<?php

namespace Welman91\FilamentRecordNumberGenerator\Resources\NumberingSequenceResource\RelationManagers;

use Welman91\FilamentRecordNumberGenerator\Resources\NumberingCounterResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class NumberingCounterRelationManager extends RelationManager
{
	protected static ?string $title = 'Counters';

	protected static string $relationship = 'counters';

	protected static ?string $relatedResource = NumberingCounterResource::class;

	public function table(Table $table): Table
	{
		return $table
			->recordActions([])
			->headerActions([]);
	}
}
