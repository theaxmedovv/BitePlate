<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Models\BpNotification;
use App\Patterns\Observer\OrderSubject;
use App\Patterns\Observer\KitchenDisplay;
use App\Patterns\Observer\ManagerDashboard;
use App\Patterns\Observer\WaiterNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ObserverPatternTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Observer pattern attaches and detaches observers
     */
    public function test_observer_pattern_attaches_observers()
    {
        $subject = new OrderSubject();
        $kitchen = new KitchenDisplay();
        $manager = new ManagerDashboard();

        $subject->attach($kitchen);
        $subject->attach($manager);

        // Both observers should be attached
        $this->assertCount(2, $this->getPrivateProperty($subject, 'observers'));
    }

    /**
     * Test: Observer pattern detaches observers
     */
    public function test_observer_pattern_detaches_observer()
    {
        $subject = new OrderSubject();
        $kitchen = new KitchenDisplay();

        $subject->attach($kitchen);
        $this->assertCount(1, $this->getPrivateProperty($subject, 'observers'));

        $subject->detach($kitchen);
        $this->assertCount(0, $this->getPrivateProperty($subject, 'observers'));
    }

    /**
     * Test: Kitchen display observer receives order notification
     */
    public function test_kitchen_display_observer_receives_notification()
    {
        $subject = new OrderSubject();
        $subject->attach(new KitchenDisplay());

        $subject->notifyObservers('order_sent_to_kitchen', [
            'order_id' => 42,
            'table'    => 5,
            'items'    => 3,
        ]);

        // Check notification was created
        $this->assertDatabaseHas('bp_notifications', [
            'type'           => 'order_sent_to_kitchen',
            'recipient_role' => 'kitchen',
            'order_id'       => 42,
        ]);
    }

    /**
     * Test: Kitchen display observer handles allergy alert
     */
    public function test_kitchen_display_observer_handles_allergy_alert()
    {
        $subject = new OrderSubject();
        $subject->attach(new KitchenDisplay());

        $subject->notifyObservers('allergy_alert', [
            'order_id'  => 42,
            'allergens' => 'Peanuts',
        ]);

        $notification = BpNotification::where('type', 'allergy_alert')->first();
        
        $this->assertNotNull($notification);
        $this->assertStringContainsString('ALLERGY', $notification->message);
        $this->assertStringContainsString('Peanuts', $notification->message);
    }

    /**
     * Test: Multiple observers notified independently
     */
    public function test_multiple_observers_notified_independently()
    {
        $subject = new OrderSubject();
        $subject->attach(new KitchenDisplay());
        $subject->attach(new ManagerDashboard());
        $subject->attach(new WaiterNotifier());

        $subject->notifyObservers('order_completed', [
            'order_id' => 42,
            'table'    => 5,
        ]);

        // Three notifications should exist (one per observer filtering)
        $this->assertDatabaseHas('bp_notifications', [
            'recipient_role' => 'kitchen',
        ]);
        $this->assertDatabaseHas('bp_notifications', [
            'recipient_role' => 'manager',
        ]);
        $this->assertDatabaseHas('bp_notifications', [
            'recipient_role' => 'waiter',
        ]);
    }

    /**
     * Helper: Get private property from object
     */
    private function getPrivateProperty($object, $property)
    {
        $reflection = new \ReflectionClass($object);
        $prop = $reflection->getProperty($property);
        $prop->setAccessible(true);
        return $prop->getValue($object);
    }
}
