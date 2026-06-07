# Task 4 — Design Pattern Scenario Investigation
## BitePlate Smart Restaurant Management System
### BTEC Level 5 HN — Unit 27: Advanced Programming (Y/615/1651)

---

## Scenario A — The Expanding Menu ("Build Your Own Burger")

**Recommended pattern: Decorator**

With over 200 possible topping combinations and new additions each season, subclassing is impractical — 200 subclasses would be needed before lunch. The Decorator pattern solves this by composing behaviour dynamically at runtime.

A `BurgerComponent` interface defines `getPrice()` and `display()`. A `BaseBurger` (Leaf) is the concrete component wrapping a standard beef patty. Each topping (`ExtraCheeseDecorator`, `BaconDecorator`, `JalapenoDecorator`) is a Decorator that wraps the existing component and adds its own price delta. A `Build Your Own Burger` then becomes:

```php
$burger = new JalapenoDecorator(
    new BaconDecorator(
        new ExtraCheeseDecorator(
            new BaseBurger('Classic Beef', 8.00)
        , 'Extra Cheese', 1.50)
    , 'Bacon', 2.00)
, 'Jalapeños', 0.75);
// price = 8.00 + 1.50 + 2.00 + 0.75 = 12.25
// display = "Classic Beef + Extra Cheese + Bacon + Jalapeños"
```

Adding a new seasonal topping requires only a new `ToppingDecorator` class — no changes to existing code.

**Alternatives considered:** The Builder pattern could construct a Burger step-by-step, but it requires a separate Director and is best suited to complex objects with mandatory construction order — burger toppings have no required sequence. The Composite pattern was also considered, but Composite is designed for tree structures where a container and a leaf are treated uniformly (e.g., a set meal containing sub-items). A burger is a single item with optional additions, not a tree — Decorator is the correct fit.

**(Merit)** The Decorator's intent is to "attach additional responsibilities to an object dynamically" (GoF). The specific problem — arbitrary combinatorial customisation with per-unit pricing — maps perfectly to this intent. Each responsibility (topping + price) is encapsulated in its own class, making the system open to extension without modification.

---

## Scenario B — The Reservation Reminder Pipeline

**Recommended pattern: Observer (with a scheduled task for the reminder)**

When a reservation is confirmed, multiple independent subsystems must react: SMS, calendar, table availability display. Each of these is a separate concern with no dependency on the others. Adding a WhatsApp notifier or loyalty points credit in future must not require changes to the reservation logic.

The `Reservation` class acts as the Subject. On creation, it calls `notifyObservers('reservation_confirmed', [...])`. Concrete Observers (`SmsNotifier`, `CalendarUpdater`, `TableAvailabilityDisplay`) are each registered independently. The two-hour reminder is handled by a scheduled Artisan command (`php artisan reservations:remind`) that runs every minute, queries upcoming reservations, and fires another notify cycle with event type `reservation_reminder`.

Adding a WhatsApp notifier is just:
```php
$reservation->attach(new WhatsAppNotifier());
```
No changes to `Reservation`, `SmsNotifier`, or any other existing class.

**Alternatives considered:** The Chain of Responsibility pattern passes a request along a chain until one handler processes it — but here *all* subsystems must act, not just the first willing handler. Observer is the correct choice because all observers are notified.

**(Merit)** Observer's formal intent is "define a one-to-many dependency between objects so that when one changes state, all its dependents are notified automatically." The reservation confirmation is exactly a one-to-many state-change event. The pattern's extensibility guarantee matches the product owner's requirement of adding new actions without touching reservation logic.

---

## Scenario C — The Franchise Rollout

**Recommended pattern: Abstract Factory**

Each branch needs location-specific menu item types (coastal seafood, city grab-and-go) while the core system stays unchanged. The head office must prevent franchise owners from touching core code.

An `AbstractBranchFactory` interface defines factory methods for each menu category:
```php
interface AbstractBranchFactory
{
    public function createStarter(): MenuItem;
    public function createMain(): MenuItem;
    public function createSpeciality(): MenuItem;
}
```
Concrete factories (`CoastalBranchFactory`, `CityBranchFactory`, `StandardBranchFactory`) implement this, returning branch-appropriate objects. The core system's `RestaurantService` depends only on `AbstractBranchFactory` — it never knows which branch it's in.

**Alternatives considered:** The simpler Factory Method pattern (one factory per type) was considered, but it does not handle the *family* of related products per location. Abstract Factory is specifically designed for creating families of related objects — coastal branch needs a related set (seafood starter, grilled-fish main, lobster speciality) that all share the coastal context. Factory Method alone would require separate factories for each item type per branch, leading to a combinatorial explosion.

**(Merit)** Abstract Factory's intent is "provide an interface for creating families of related or dependent objects without specifying their concrete classes." The franchise scenario is precisely this: each branch is a *family* of related menu items that must be created together. The head office publishes the `AbstractBranchFactory` interface; franchise owners implement their own concrete factory — contributing branch customisation without ever touching core code.

---

## Scenario D — The End-of-Night Report

**Recommended pattern: Iterator (with Singleton governing the log)**

The order history may contain hundreds of records; its internal storage format may change. Reporting logic must traverse all records without coupling to the storage mechanism.

The `OrderHistoryLog` Singleton provides access to the log. `OrderHistoryIterator` implements PHP's `\Iterator` interface, walking log records one by one. Report generation methods (`revenueByCategory()`, `topDishes()`, `cancelledAfterPrep()`) are methods on the iterator itself — they traverse via `while ($iterator->valid()) { ... $iterator->next(); }`.

If storage changes from SQLite to a Redis sorted set, only the iterator's `current()` and `next()` internals change. The reporting methods do not change. The manager's report controller calls:

```php
$iterator = new OrderHistoryIterator($log->all());
$revenue  = $iterator->revenueByCategory();
$topThree = $iterator->topDishes(3);
```

**Cancelled-after-prep** detection is a filter in `topDishes()` that checks a `cancelled_after_prep` boolean on each record.

**Alternatives considered:** Using Laravel's Collection methods directly (e.g., `->groupBy()`, `->sortByDesc()`) would work but couples the reporting code to the Eloquent Collection type. If storage ever moved to an external API, every reporting query would break. The Iterator pattern's abstraction layer future-proofs the reporting code.

**(Merit)** Iterator's intent is "provide a way to access the elements of an aggregate object sequentially without exposing its underlying representation." The phrase "may change in future" in the scenario is the exact motivation for this pattern — decoupling traversal from the collection type is Iterator's core value proposition.

---

## Scenario E — The Multi-Station Kitchen

**Recommended pattern: Chain of Responsibility for routing, Observer for master view**

*(Distinction — critical comparison)*

**Option 1: Chain of Responsibility**
A `KitchenRoutingChain` passes each order item through a chain of station handlers. `HotStationHandler` checks if the item is a hot dish; if yes, sends it to the hot display; if not, passes to the next handler. `ColdStationHandler` handles salads and raw dishes. `DessertStationHandler` handles desserts. The chain terminates with a `DefaultHandler`.

```
Item → HotHandler → ColdHandler → DessertHandler → Default
```

*Advantage:* Simple to extend — add a `GrillStationHandler` by inserting it into the chain. The waiter's interface sends an order; routing is invisible to the waiter.

*Disadvantage:* Only one handler in the chain processes each item, which is the correct behaviour here. However, if an item belongs to two categories (e.g., a hot dessert like flambé), Chain of Responsibility by default stops at the first matching handler — an edge case to handle.

**Option 2: Observer (my recommendation)**
Order items are events. When an order arrives, an `OrderItemSubject` fires `item_dispatched` for each line item. Three observers — `HotStationObserver`, `ColdStationObserver`, `DessertStationObserver` — each check `if ($item->station === 'hot')` and add the item to their queue if it matches. A fourth `HeadChefMasterViewObserver` always receives *all* items for the master display.

*Advantage:* The head chef's master view requirement fits Observer perfectly — one event, four concurrent observers. Chain of Responsibility would require a separate mechanism for the master view to receive all items.

*Disadvantage:* All observers execute for every item, meaning two irrelevant observers are invoked per item (they do nothing). This is marginal overhead.

**Final recommendation: Observer.** The master view requirement — where the head chef sees *all* orders simultaneously — is the deciding factor. Chain of Responsibility is designed for exactly-one handler scenarios. Observer's broadcast semantics handle the 3+1 station pattern elegantly: three station observers filter for their type, and one master-view observer receives everything. Adding a fourth station is just adding a new observer class and registering it.

**(Distinction)** Chain of Responsibility vs Observer is the key trade-off here. CoR's single-handler guarantee is a weakness in this scenario, not a strength. The waiter's interface simplicity is preserved regardless of choice — both patterns hide routing entirely. Observer's extensibility for additional stations and the master view makes it the clearly superior choice.

---

*Word count (Task 4): approximately 1,050 words.*
