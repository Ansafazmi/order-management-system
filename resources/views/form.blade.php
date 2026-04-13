
<form action="{{ route('order.store') }}" method="POST">
    @csrf
    <h3>Shipping Details</h3>
    <input type="text" name="address" placeholder="Full Address" required>
    
    
    <input type="hidden" name="items[0][qty]" value="2">
    <input type="hidden" name="items[0][price]" value="50.00">

    <button type="submit">Place Order</button>
</form>
