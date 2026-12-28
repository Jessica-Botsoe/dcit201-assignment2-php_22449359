// Name: Jessica Makafui Botsoe
// Student ID: 22449359

## Encapsulation: `private` vs `readonly`

- **`private` (visibility / access control):** Restricts access to a property or method so it can only be read or modified from inside the class itself. External code cannot read or overwrite it directly.
- **`readonly` (immutability after initialization):** Allows a property to be written only once (typically in the constructor), after which any attempt to reassign it throws an `Error`. On its own, `readonly` does **not** hide the value from outside code.

### Why `$studentId` is `public readonly` while `$scores` is `private`
- **`public readonly string $studentId`:** A student ID is safe for external code to read (for display or lookups), so `public` is convenient, while `readonly` guarantees it cannot be altered after the record is created.
- **`private array $scores`:** Course scores must be validated before entering the record (valid format, `0–100` range, no duplicates) and should not be exposed or mutated directly as a raw array from outside the class.

## Inheritance & Visibility Notes

### Why `SmartPhone` can use `$this->name` but not `$this->sku`
- **`protected string $name`:** Accessible inside `Product` and any subclass (`FoodItem`, `ElectronicItem`, `SmartPhone`), so `SmartPhone` can read or update `$this->name` directly.
- **`private string $sku`:** Strictly scoped to `Product`. Even subclasses cannot access `$this->sku` directly; they must go through `getSku()` (or `parent::getSummary()`).

### Overriding `final public function getSku()` in `FoodItem`
If you temporarily add `public function getSku(): string { return 'OVERRIDE'; }` inside `FoodItem`, PHP fails at compile/load time with a fatal error:

```text
Fatal error: Cannot override final method Product::getSku() in ...\q2-inheritance\FoodItem.php on line ...

checkout() stays polymorphic: It only calls $method->getName() and $method->getFee($amount), with zero if, switch, or instanceof checks.
Rounding: MobileMoney and CardPayment round fees to 2 decimal places so currency arithmetic stays predictable; BankTransfer always returns 3.50.
## Abstraction, Template Method & Composition Notes

### Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`
- **`final public function export()`:** Implements the Template Method pattern so every report follows the exact same sequence (header, rows, footer) and cannot be bypassed or accidentally broken by subclasses.
- **`abstract protected function formatHeader()` / `formatRow()`:** Force each concrete exporter to define its own format-specific syntax (CSV columns vs. Markdown table rows) while keeping the overall structure consistent.

### Roles of Interface, Abstract Class, and Trait
- **Interface (`Exportable`):** Defines the public contract (`export()`, `getFileExtension()`) so `saveReport()` can accept any exporter without caring about its inheritance hierarchy.
- **Abstract Class (`ReportExporter`):** Holds shared state (`$title`, `$date`), shared workflow (`export()`), default footer formatting, and abstract hooks for subclasses.
- **Trait (`Timestampable`):** Provides reusable horizontal behavior (`stamp()`) that can be mixed into classes without forcing a single-inheritance relationship.
