<?php

namespace App\Patterns\Command;

/**
 * Command Pattern — CommandInterface
 *
 * Defines the contract every kitchen action must honour.
 * execute() carries out the action; undo() reverses it.
 * This lets KitchenQueue store, replay, or roll back any action
 * without knowing the details of what that action actually does.
 */
interface CommandInterface
{
    public function execute(): void;

    public function undo(): void;

    public function getDescription(): string;
}
