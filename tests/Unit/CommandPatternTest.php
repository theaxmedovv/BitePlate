<?php

namespace Tests\Unit;

use App\Models\KitchenCommand;
use App\Patterns\Command\ExecuteKitchenCommand;
use App\Patterns\Command\CompleteKitchenCommand;
use App\Patterns\Command\CommandInvoker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommandPatternTest extends TestCase
{
    use RefreshDatabase;

    protected KitchenCommand $kitchenCommand;

    public function setUp(): void
    {
        parent::setUp();

        $this->kitchenCommand = KitchenCommand::create([
            'order_id'   => 1,
            'status'     => 'pending',
            'started_at' => null,
        ]);
    }

    /**
     * Test: Execute command changes status to in_progress
     */
    public function test_execute_kitchen_command_changes_status()
    {
        $command = new ExecuteKitchenCommand($this->kitchenCommand);
        $command->execute();

        $this->kitchenCommand->refresh();
        $this->assertEquals('in_progress', $this->kitchenCommand->status);
        $this->assertNotNull($this->kitchenCommand->started_at);
    }

    /**
     * Test: Undo reverts command status
     */
    public function test_execute_command_undo_reverts_status()
    {
        $command = new ExecuteKitchenCommand($this->kitchenCommand);
        
        $command->execute();
        $this->assertEquals('in_progress', $this->kitchenCommand->status);

        $command->undo();
        $this->kitchenCommand->refresh();
        $this->assertEquals('pending', $this->kitchenCommand->status);
    }

    /**
     * Test: Complete command marks kitchen command done
     */
    public function test_complete_kitchen_command_marks_done()
    {
        $this->kitchenCommand->update(['status' => 'in_progress']);

        $command = new CompleteKitchenCommand($this->kitchenCommand);
        $command->execute();

        $this->kitchenCommand->refresh();
        $this->assertEquals('completed', $this->kitchenCommand->status);
        $this->assertNotNull($this->kitchenCommand->completed_at);
    }

    /**
     * Test: Command invoker executes commands
     */
    public function test_command_invoker_executes_command()
    {
        $invoker = new CommandInvoker();
        $command = new ExecuteKitchenCommand($this->kitchenCommand);

        $invoker->execute($command);

        $this->kitchenCommand->refresh();
        $this->assertEquals('in_progress', $this->kitchenCommand->status);
    }

    /**
     * Test: Command invoker supports undo
     */
    public function test_command_invoker_supports_undo()
    {
        $invoker = new CommandInvoker();
        $command = new ExecuteKitchenCommand($this->kitchenCommand);

        $invoker->execute($command);
        $this->assertEquals('in_progress', $this->kitchenCommand->status);

        $invoker->undo();
        $this->kitchenCommand->refresh();
        $this->assertEquals('pending', $this->kitchenCommand->status);
    }

    /**
     * Test: Command invoker supports redo
     */
    public function test_command_invoker_supports_redo()
    {
        $invoker = new CommandInvoker();
        $command = new ExecuteKitchenCommand($this->kitchenCommand);

        $invoker->execute($command);
        $invoker->undo();
        
        $this->kitchenCommand->refresh();
        $this->assertEquals('pending', $this->kitchenCommand->status);

        $invoker->redo();
        $this->kitchenCommand->refresh();
        $this->assertEquals('in_progress', $this->kitchenCommand->status);
    }

    /**
     * Test: Command invoker maintains history
     */
    public function test_command_invoker_maintains_history()
    {
        $invoker = new CommandInvoker();
        
        $command1 = new ExecuteKitchenCommand($this->kitchenCommand);
        $command2 = new CompleteKitchenCommand($this->kitchenCommand);

        $invoker->execute($command1);
        $invoker->execute($command2);

        $this->kitchenCommand->refresh();
        $this->assertEquals('completed', $this->kitchenCommand->status);

        $invoker->undo();
        $this->kitchenCommand->refresh();
        $this->assertEquals('in_progress', $this->kitchenCommand->status);

        $invoker->undo();
        $this->kitchenCommand->refresh();
        $this->assertEquals('pending', $this->kitchenCommand->status);
    }

    /**
     * Test: New command clears redo history
     */
    public function test_new_command_clears_redo_history()
    {
        $invoker = new CommandInvoker();
        $cmd1 = new ExecuteKitchenCommand($this->kitchenCommand);

        $invoker->execute($cmd1);
        $invoker->undo();

        // Create new command at different point in history
        $invoker->execute($cmd1);
        
        // Redo should not be available
        $invoker->redo(); // Should do nothing
        
        $this->kitchenCommand->refresh();
        $this->assertEquals('in_progress', $this->kitchenCommand->status);
    }
}
