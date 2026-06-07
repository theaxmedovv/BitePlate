# Task 1 — OOP & Design Patterns Report
## BitePlate Smart Restaurant Management System
### BTEC Level 5 HN — Unit 27: Advanced Programming (Y/615/1651)

---

## Section 1a — OOP Paradigm Characteristics

### 1. Encapsulation

Encapsulation bundles data and the methods that operate on it into a single unit, hiding internal state from the outside world. It protects sensitive data from direct external manipulation.

**BitePlate application:** The `Staff` model hides its `pin` field from all serialisation via Laravel's `$hidden` array. Role-based permissions are encapsulated in a private constant — controllers cannot see or modify the permission map; they can only call `$staff->can('generate_bill')` and receive a boolean.

```php
class Staff extends Model
{
    protected $hidden = ['pin']; // pin never appears in JSON responses

    private const PERMISSIONS = [
        'manager'   => ['view_tables', 'generate_bill', 'view_reports', ...],
        'cashier'   => ['view_billing', 'generate_bill'],
        'head_chef' => ['view_kitchen', 'execute_kitchen', 'undo_kitchen'],
        'waiter'    => ['view_tables', 'seat_customer', 'place_order'],
    ];

    public function can(string $permission): bool
    {
        return in_array($permission, self::PERMISSIONS[$this->role] ?? [], true);
    }
}
```

The billing totals in `Order` are only ever written via the `BillingFacade::generateBill()` method, which validates and calculates before persisting. No controller updates `total` directly.

---

### 2. Polymorphism

Polymorphism allows different object types to respond to the same method call in different ways, letting client code work with the parent type without knowing the concrete subtype.

**BitePlate application:** The `MenuItem` model's `getTypeBadgeAttribute()` method is called identically for a `starter`, `main`, `dessert`, `beverage`, or `combo` item — but each returns a different Tailwind CSS colour class. The Blade template never needs an `if/switch` for the type; it simply writes `{{ $item->type_badge }}`.

```php
// Same call, different behaviour per type — polymorphism
public function getTypeBadgeAttribute(): string
{
    return match ($this->type) {
        'starter'  => 'bg-blue-100 text-blue-700',
        'main'     => 'bg-purple-100 text-purple-700',
        'dessert'  => 'bg-pink-100 text-pink-700',
        'beverage' => 'bg-cyan-100 text-cyan-700',
        'combo'    => 'bg-amber-100 text-amber-700',
    };
}
```

The `PricingStrategyInterface::calculate(Order $order)` is another example: callers always call `$strategy->calculate($order)` — whether the concrete object is `StandardPricing`, `HappyHourPricing`, or `LoyaltyCardPricing` is irrelevant.

---

### 3. Inheritance

Inheritance allows a subclass to extend a parent class, reusing and specialising its behaviour without duplication.

**BitePlate application:** All five Factory classes (`StarterFactory`, `MainCourseFactory`, `DessertFactory`, `BeverageFactory`, `ComboFactory`) implement the `MenuItemFactoryInterface`. They share the same `create()` contract but each injects a different `type` string into the Eloquent model, producing the correct subtype. The `MenuItemDecorator` uses inheritance to wrap any `MenuItemComponent` and delegate unchanged calls upward, with subclasses only overriding the methods they modify.

```php
abstract class MenuItemDecorator implements MenuItemComponent
{
    public function __construct(protected readonly MenuItemComponent $wrapped) {}

    // Base implementation delegates — subclasses selectively override
    public function getName(): string  { return $this->wrapped->getName(); }
    public function getPrice(): float  { return $this->wrapped->getPrice(); }
}

class ExtraToppingDecorator extends MenuItemDecorator
{
    public function getPrice(): float
    {
        return $this->wrapped->getPrice() + $this->toppingPrice; // extends, not replaces
    }
}
```

---

### 4. Abstraction

Abstraction defines a contract (what something must do) without specifying how it does it. Abstract classes and interfaces are the primary vehicles for this.

**BitePlate application:** Five interfaces form the abstraction layer:

| Interface | Abstracts |
|-----------|-----------|
| `CommandInterface` | Any kitchen action (execute + undo) |
| `PricingStrategyInterface` | Any discount algorithm |
| `ObserverInterface` | Any notification recipient |
| `TableStateInterface` | Any table lifecycle state |
| `MenuItemFactoryInterface` | Any menu item creation factory |

None of these interfaces expose implementation detail. `KitchenQueue` depends only on `CommandInterface`; it never imports `PrepareOrderCommand` — making it trivially extensible.

```php
interface CommandInterface
{
    public function execute(): void;
    public function undo(): void;
    public function getDescription(): string;
}
```

---

### 5. Constructors

Constructors initialise an object's state when it is created. PHP uses `__construct()`.

**BitePlate application:** Every Command object receives the `Order` and `KitchenCommand` record it operates on via constructor injection, making their dependencies explicit and testable:

```php
class PrepareOrderCommand implements CommandInterface
{
    private string $previousStatus;

    public function __construct(
        private readonly Order $order,          // Receiver
        private readonly KitchenCommand $record // Persistence record for undo
    ) {}
}
```

The `KitchenQueue` singleton registered in `AppServiceProvider::register()` is constructed once per application lifecycle. Eloquent Models use parent constructors inherited from `Model::__construct()`, which merges `$fillable` and `$casts` configurations.

PHP does not have destructors in the traditional sense for web requests (memory is freed at request end), but the `BillingFacade::generateBill()` method transitions the billing lifecycle: it calculates, persists, notifies, then logs — effectively acting as a finalisation routine for an order.

---

### 6. Generics and Containers

PHP does not have true generics, but typed collections achieve the same goal — ensuring a container only holds objects of the expected type.

**BitePlate application:**

```php
// Typed return: Collection of OrderHistoryLog models
public function getByDateRange(string $from, string $to): Collection { ... }

// Array typed: only CommandInterface objects enter the history
/** @var CommandInterface[] */
private array $observers = [];

// Laravel Collection with typed closure:
$beveragePrices = $order->orderItems
    ->filter(fn(OrderItem $item) => $item->menuItem->type === 'beverage')
    ->map(fn(OrderItem $item) => $item->unit_price);
```

The `KitchenQueue::getPendingQueue()` returns a `Collection<KitchenCommand>` sorted by priority — a typed queue of commands. The `OrderHistoryIterator` wraps a `Collection` and implements PHP's native `\Iterator` interface, providing strongly-typed traversal.

---

## Section 1b — OOP Class Relationships

### 1. Generalisation / Inheritance
A subclass extends a parent, inheriting its attributes and methods.

**BitePlate example:** `ExtraToppingDecorator extends MenuItemDecorator implements MenuItemComponent`. The decorator hierarchy inherits the abstract delegation behaviour from `MenuItemDecorator` and specialises `getName()` and `getPrice()`. Similarly, all five concrete factories implement `MenuItemFactoryInterface`, generalising the concept of "something that can create a menu item."

---

### 2. Realisation
A class implements an interface — committing to a contract without inheriting implementation.

**BitePlate example:** `PrepareOrderCommand implements CommandInterface`. The class realises the `CommandInterface` contract (execute + undo + getDescription) with its own concrete logic. `WaiterNotifier implements ObserverInterface` realises the `update(string, array)` contract. Because these are interface realisations (not class inheritance), multiple concrete implementations can coexist without coupling.

---

### 3. Dependency
A class uses another class temporarily (passed as a parameter or created locally), without owning it.

**BitePlate example:** `OrderController` depends on `OrderService` — it is injected via the constructor and used only during the request. `BillingFacade` depends on `PricingStrategyFactory::make()`, which is a static call creating a transient strategy object. Neither controller holds a long-lived reference to the service.

```php
class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService // dependency injection
    ) {}
}
```

---

### 4. Aggregation
A "has-a" relationship where the parts can exist independently of the whole.

**BitePlate example:** `RestaurantTable` aggregates `Order` objects via a `hasMany()` relationship. An Order can theoretically exist independently in the database even if the table record were deleted (in a loose data model). More clearly, `OrderSubject` aggregates a list of `ObserverInterface` instances — the observers are created independently and attached:

```php
$subject = new OrderSubject();
$subject->attach(new WaiterNotifier());   // Observer exists independently
$subject->attach(new ManagerDashboard()); // Created elsewhere, just referenced
```

---

### 5. Composition
A strong "owns-a" relationship: the parts cannot exist without the whole. Deletion of the parent destroys the children.

**BitePlate example:** `OrderItem` is composed within `Order`. The migration defines `cascadeOnDelete()` — if an Order is deleted, all its OrderItems are deleted automatically. An OrderItem has no meaning outside its Order context. Similarly, `BillLineItems` conceptually cannot exist outside a Bill; the `items_summary` JSON column in `OrderHistoryLog` is embedded data with no independent existence.

```php
// Composition enforced at DB level
$table->foreignId('order_id')->constrained()->cascadeOnDelete();
```

---

## Section 1c — Design Pattern Analysis

### Creational — Singleton Pattern (Order History Log)

**Problem it solves:** Multiple subsystems (billing, kitchen, reporting) all need access to the same audit log. Without a Singleton, each subsystem might create its own log instance, leading to inconsistent records or data written to different storage locations.

**Key participants:**
- **Singleton class:** `OrderHistoryLog` — holds a private static `$instance` property.
- **Private constructor:** Prevents external instantiation (`new OrderHistoryLog()` is forbidden).
- **Static factory method:** `getInstance()` — the one controlled entry point.
- **Persistence layer:** The `order_history_logs` SQLite table — the true single record across request boundaries.

**Why it suits BitePlate:** The order history must be a globally consistent, append-only audit trail. The Singleton guarantees that `append()` always writes to the same log object within a request and `all()` always reads from the same source.

**Merit — Trade-offs:**
- **Gain:** Global access without passing the object through every layer; guaranteed single source of truth within a process.
- **Complexity introduced:** Makes unit testing harder because a Singleton carries state between tests. PHP's static properties persist for the process lifetime, so a test that appends a record would pollute subsequent tests unless the instance is reset. Thread safety is also a concern in long-running processes (e.g., Laravel Octane) — a naive Singleton is not thread-safe.

---

### Structural — Decorator Pattern (Meal Customisation)

**Problem it solves:** BitePlate needs 200+ possible combinations of customisations (toppings, allergen flags, special prep) for any dish. Creating a subclass for every combination (e.g., `ChickenWithExtraCheeseAndAllergenFlagAndWellDone`) would produce an unmanageable class explosion.

**Key participants:**
- **Component interface:** `MenuItemComponent` — defines `getName()`, `getPrice()`, `getCustomisations()`.
- **Concrete component:** `ConcreteMenuItem` — wraps a real `MenuItem` Eloquent model.
- **Abstract decorator:** `MenuItemDecorator` — delegates to wrapped component.
- **Concrete decorators:** `ExtraToppingDecorator`, `AllergenFlagDecorator`, `SpecialPrepDecorator`.

**How it organises classes:** Decorators form a chain. Each wraps the previous result, adding one concern at a time:
```php
$item = new AllergenFlagDecorator(
    new ExtraToppingDecorator(
        new ConcreteMenuItem($baseItem), 'Extra Cheese', 1.50
    ), 'Nut allergy'
);
// getName() → "Chicken [+ Extra Cheese] [⚠ Nut allergy]"
// getPrice() → 14.00 + 1.50 = 15.50
```

**Merit — Trade-offs:**
- **Gain:** New customisation types can be added as new decorator classes — zero changes to existing code.
- **Complexity:** Debugging a deeply-nested decorator chain is difficult; the object identity changes at each wrapping layer.

---

### Behavioural — Command Pattern (Kitchen Queue)

**Problem it solves:** Kitchen actions (prepare, cancel, expedite) need to be encapsulated, queued, prioritised, and undone. Passing strings or calling methods directly makes undo impossible and prevents persisting the action history.

**Key participants:**
- **Command interface:** `CommandInterface` — `execute()`, `undo()`, `getDescription()`.
- **Concrete commands:** `PrepareOrderCommand`, `CancelOrderCommand`, `ExpediteOrderCommand`.
- **Invoker:** `KitchenQueue` — stores and dispatches commands without knowing their internals.
- **Receiver:** `Order` (Eloquent model) — the object whose state is actually changed.

**How it manages communication:** The `KitchenQueue` (Invoker) calls `$command->execute()`. It does not care what the command does; it only stores the command record in the database for replay or undo. The `undoLast()` method loads the last executed command for an order and calls `$command->undo()`, which restores the previous state from the snapshot.

**Merit — Trade-offs:**
- **Gain:** Complete decoupling of "who triggers the action" from "what the action does"; undo/redo for free; command history for audit.
- **Complexity:** Every new kitchen action requires a new class. For very simple operations this overhead can feel excessive — a simple function call would suffice if undo were not needed.

---

### Distinction — Section 1d: How OOP Principles are the Foundation of Reusable Design Patterns

Design patterns are documented solutions to recurring design problems. Their power — and their reusability across languages and domains — derives entirely from two OOP principles: **abstraction** and **polymorphism**.

Abstraction defines *what* a participant must do, not *how*. Every pattern exploits this: the Command pattern's `CommandInterface` declares `execute()` and `undo()` — the `KitchenQueue` Invoker depends exclusively on this abstraction. It can queue a `PrepareOrderCommand`, a `CancelOrderCommand`, or any future `ModifyOrderCommand` without a single line of Invoker code changing. This is the Open/Closed Principle made concrete: open for extension (new command types), closed for modification (the queue never changes).

Polymorphism makes this substitutability runtime-flexible. When `KitchenQueue::dispatch()` resolves a command via the `match` expression and calls `$command->execute()`, PHP dispatches to the correct concrete implementation dynamically. The caller never needs to know the type. The Strategy pattern depends on this even more directly: `BillingFacade` holds a `PricingStrategyInterface` reference and calls `$strategy->calculate($order)` — whether the object is `StandardPricing`, `HappyHourPricing`, or `LoyaltyCardPricing` is resolved at the moment of the call. Swapping pricing algorithms at runtime with no billing code change is only possible because of polymorphic dispatch.

Without these two principles, patterns collapse into rigid, language-specific constructs. In C (no polymorphism), you would simulate the Command pattern with function pointers and unions — fragile and error-prone. In PHP, the interface contract guarantees type safety and lets the IDE infer methods, while PHP's dynamic dispatch ensures the right `execute()` runs. Patterns are therefore not PHP-specific recipes; they are abstract blueprints that any language with abstraction and polymorphism can implement. The GoF authors wrote their catalogue in C++ but noted that patterns were language-agnostic precisely because they relied on these two principles rather than language syntax. BitePlate's ten patterns confirm this: the Command, Observer, Strategy, and State patterns are each expressed through a 3–4 line interface, and the complexity lives only in the concrete classes — making each addition isolated, testable, and free to grow independently.

---

## Section 1d — Open-Ended Design Questions

### Question A — Allergy Alert System

I would use the **Observer pattern**. A `CustomerOrder` class (the Subject) maintains a list of `AllergyObserver` objects. When an allergen-flagged item is added, the Subject calls `notifyObservers('allergy_alert', [...])`, and each observer (a `KitchenAlertObserver`, `WaiterAlertObserver`, `ManagerAlertObserver`) reacts independently. Adding a new recipient — say a compliance logger or a WhatsApp notifier — requires only creating a new class implementing `ObserverInterface` and registering it, with no changes to the order or existing observers. This satisfies the Open/Closed Principle and is already demonstrated in BitePlate's `OrderService::sendToKitchen()` where allergy alerts fire through the Observer chain.

---

### Question B — Dynamic Menu Pricing

I would use the **Strategy pattern** combined with a **factory or time-based resolver**. A `PricingStrategyInterface` defines `calculate(order)`. The three concrete strategies (`StandardPricing`, `QuietHoursPricing` at 20% off, `WeekendSurchargePricing` at +10%) are swappable at runtime. A `PricingStrategyResolver::resolveForCurrentTime()` method checks `now()->dayOfWeek` and `now()->hour` and returns the appropriate strategy object. The `Bill` class depends only on the interface — adding a fourth mode (e.g., `ChristmasSurcharge`) requires only a new class and one extra case in the resolver, with zero changes to billing logic.

---

### Question C — Order History Analytics

The order history log itself is governed by the **Singleton pattern** — one global `OrderHistoryLog` instance ensures all writes go to the same append-only `order_history_logs` table. For traversal, I would use the **Iterator pattern**: `OrderHistoryIterator` implements PHP's `\Iterator` interface, walking records one-by-one without exposing the underlying collection type. The manager's dashboard calls `$iterator->topDishes(10)` and `$iterator->revenueByCategory()` — if storage ever changes from SQLite to Redis or an external API, only `OrderHistoryIterator`'s internal fetch logic changes; the reporting code is untouched.

---

### Question D — Legacy Kitchen Display System

The **Adapter (structural) pattern** addresses this directly. I would create a `LegacyKitchenDisplayAdapter` class that implements our internal `KitchenDisplayInterface` but internally translates calls to the legacy SDK's methods:

```php
class LegacyKitchenDisplayAdapter implements KitchenDisplayInterface
{
    public function __construct(private LegacySDK $sdk) {}

    public function showOrder(Order $order): void
    {
        // Translate our Order into the format the old SDK expects
        $this->sdk->postTicket($order->id, $order->items_csv, $order->table_number);
    }
}
```
Our system talks to `KitchenDisplayInterface`; the adapter bridges to the incompatible SDK. No rewrite of the display software is needed.

---

### Question E — Staff Permission System

I would model this with the **Role-based permission map** already in the `Staff` model, plus the **Decorator pattern** for permission-checking middleware. Each role has a fixed permission set (encapsulated in `Staff::PERMISSIONS`). For extension, I could wrap controllers in a `PermissionCheckDecorator` that inspects `$staff->can($permission)` before delegating. This is preferable to a sprawling `if/switch` in every controller. If a new role (e.g., "Floor Manager" with billing rights but no kitchen rights) is added, a new entry in the `PERMISSIONS` constant is all that changes — no new classes or conditional logic required.

---

*Word count (Sections 1a–1d): approximately 2,100 words. Code examples not counted.*
