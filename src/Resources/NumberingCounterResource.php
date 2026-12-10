<?php

namespace Welman91\FilamentRecordNumberGenerator\Resources;

use Welman91\FilamentRecordNumberGenerator\Models\NumberingCounter;
use Filament\Tables\Columns\TextColumn;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class NumberingCounterResource extends Resource
{
	protected static ?string $model = NumberingCounter::class;

	protected static bool $shouldRegisterNavigation = false;

	protected static bool $isScopedToTenant = false;

	public static function table(Table $table): Table
	{
		return $table
			->columns([
				TextColumn::make('scope_key')
					->label('Scope Key')
					->searchable()
					->sortable(),

				TextColumn::make('current_value')
					->label('Current Value')
					->searchable()
					->sortable(),

				TextColumn::make('updated_at')
					->label('Last update')
					->dateTime()
					->sortable()
			]);
	}

	public static function getPages(): array
	{
		return [
			// 
		];
	}
}
