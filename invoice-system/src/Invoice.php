<?php

/**
 * Invoice Class
 *
 * Handles invoice creation and management
 * Started: 2 weeks ago
 * Last modified: Friday (was in a hurry)
 */
class Invoice
{

    private $customer;
    private $items = [];
    private $discount = 0;
    private $id;
    private $createdAt;

    public function __construct($customerName)
    {
        $this->customer = $customerName;
        $this->id = time(); // Not sure if this is the best approach...
        $this->createdAt = date('Y-m-d H:i:s');
    }

    /**
     * Add an item to the invoice
     * Note: Make sure to use consistent naming!
     */
    public function addItem($name, $price, $quantity)
    {
        // No validation yet - add later?
        $this->items[] = [
            'name' => $name,
            'price' => $price,
            'qty' => $quantity  // Using 'qty' here
        ];
    }

    /**
     * Calculate total
     * BUG: This doesn't match up with addItem() - need to fix
     */
    public function getTotal()
    {
        $total = 0;
        foreach ($this->items as $item) {

            // ORIGINAL (buggy)
            // $total += $item['price'] * $item['quantity'];

            // FIX (use correct key)
            $total += $item['price'] * $item['qty'];
        }
        return $total - $this->discount;
    }

    /**
     * Apply discount to invoice
     */
    public function applyDiscount($percent)
    {
         if ($percent < 0 || $percent > 100) {
            throw new Exception("Invalid discount percentage");
        }

        // Calculate subtotal
        $subtotal = 0;
        foreach ($this->items as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }

        // Apply discount
        $this->discount = $subtotal * ($percent / 100);
        //throw new Exception("Discount feature incomplete - need business rules from client");
    }

    /**
     * Get invoice ID
     */

    public function getId()
    {
        return $this->id;
    }
    /**
     * Get customer name
     */

    public function getCustomer()
    {
        return $this->customer;
    }

    /**
     * Get Items Array
     */

    public function getItems()
    {
        return $this->items;
    }

     /**
      * Convert invoice to array for JSON serialization
      */
    public function toArray()
    {
        return [
            'id' => $this->id,
            'customer' => $this->customer,
            'items' => $this->items,
            'discount' => $this->discount,
            'total' => $this->getTotal(),
            'created_at' => $this->createdAt
        ];
    }

    /**
     * Save invoice to file
     */
    public function saveToFile($filename = 'data/invoices.json')
    {
        $data = $this->toArray();

        // ORIGINAL (overwrites file)
        // file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));

        // FIX (append instead of overwrite)
        if (file_exists($filename)) {
            $existing = json_decode(file_get_contents($filename), true);

            if (isset($existing['id'])) {
                $existing = [$existing];
            }
        } else {
            $existing = [];
        }

        $existing[] = $data;

        file_put_contents($filename, json_encode($existing, JSON_PRETTY_PRINT));
        return true;
    }

    public static function loadFromFile($id, $filename = 'data/invoices.json')
    {
        if (!file_exists($filename)) {
            throw new Exception("Invoice file not found");
        }

        $contents = file_get_contents($filename);
        $invoices = json_decode($contents, true);

        if (isset($invoices['id'])) {
            $invoices = [$invoices];
        }

        foreach ($invoices as $invoiceData) {
            if ($invoiceData['id'] == $id) {
                $invoice = new Invoice($invoiceData['customer']);
                $invoice->id = $invoiceData['id'];
                $invoice->discount = $invoiceData['discount'];

                foreach ($invoiceData['items'] as $item) {

                    // ORIGINAL (inconsistent key handling)
                    // $qty = isset($item['quantity']) ? $item['quantity'] : $item['qty'];

                    // FIX (use consistent key)
                    $invoice->addItem($item['name'], $item['price'], $item['qty']);
                }

                return $invoice;
            }
        }

        throw new Exception("Invoice not found: " . $id);
    }

    
}

