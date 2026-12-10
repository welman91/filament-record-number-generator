<?php

namespace Welman91\FilamentRecordNumberGenerator\Models;

use Welman91\FilamentRecordNumberGenerator\Policies\NumberingCounterPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

#[UsePolicy(NumberingCounterPolicy::class)]
class NumberingCounter extends Model
{
	protected $guarded = [];

	protected function casts(): array
	{
		return [
			'current_value' => 'integer',
		];
	}

	public function sequence(): BelongsTo
	{
		return $this->belongsTo(NumberingSequence::class, 'numbering_sequence_id');
	}
}
