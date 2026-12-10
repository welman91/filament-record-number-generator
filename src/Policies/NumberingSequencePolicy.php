<?php

declare(strict_types=1);

namespace Welman91\FilamentRecordNumberGenerator\Policies;

use Welman91\FilamentRecordNumberGenerator\Models\NumberingSequence;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class NumberingSequencePolicy
{
	use HandlesAuthorization;

	public function viewAny(AuthUser $authUser): bool
	{
		return $authUser->can('ViewAny:NumberingSequence');
	}

	public function view(
		AuthUser $authUser,
		NumberingSequence $numberingSequence
	): bool {
		return $authUser->can('View:NumberingSequence');
	}

	public function create(AuthUser $authUser): bool
	{
		return $authUser->can('Create:NumberingSequence');
	}

	public function update(
		AuthUser $authUser,
		NumberingSequence $numberingSequence
	): bool {
		return $authUser->can('Update:NumberingSequence');
	}

	public function delete(
		AuthUser $authUser,
		NumberingSequence $numberingSequence
	): bool {
		return $authUser->can('Delete:NumberingSequence');
	}

	public function deleteAny(AuthUser $authUser): bool
	{
		return $authUser->can('DeleteAny:NumberingSequence');
	}

	public function restore(
		AuthUser $authUser,
		NumberingSequence $numberingSequence
	): bool {
		return $authUser->can('Restore:NumberingSequence');
	}

	public function forceDelete(
		AuthUser $authUser,
		NumberingSequence $numberingSequence
	): bool {
		return $authUser->can('ForceDelete:NumberingSequence');
	}

	public function forceDeleteAny(AuthUser $authUser): bool
	{
		return $authUser->can('ForceDeleteAny:NumberingSequence');
	}

	public function restoreAny(AuthUser $authUser): bool
	{
		return $authUser->can('RestoreAny:NumberingSequence');
	}

	public function replicate(
		AuthUser $authUser,
		NumberingSequence $numberingSequence
	): bool {
		return $authUser->can('Replicate:NumberingSequence');
	}

	public function reorder(AuthUser $authUser): bool
	{
		return $authUser->can('Reorder:NumberingSequence');
	}
}
