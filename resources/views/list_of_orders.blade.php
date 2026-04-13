<form action="process_order.php" method="POST">
    <h3>Customer Details</h3>
    <input type="text" name="user_name" placeholder="Full Name" required>
    <input type="email" name="user_email" placeholder="Email" required>

    <h3>Select Products</h3>
    <div class="product-item">
        <label>Product A ($10):</label>
        <input type="hidden" name="product_id[]" value="1">
        <input type="number" name="quantity[]" min="0" value="0">
    </div>
    <div class="product-item">
        <label>Product B ($20):</label>
        <input type="hidden" name="product_id[]" value="2">
        <input type="number" name="quantity[]" min="0" value="0">
    </div>
    
    <button type="submit">Place Order</button>
</form>
