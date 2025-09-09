@extends('layouts.marketplace')

@section('title', 'Test Navigation')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Navigation Test Page</h5>
                </div>
                <div class="card-body">
                    <h3>Navigation Icons Should Be Visible Above</h3>
                    <p>This page is specifically to test navigation visibility:</p>
                    <ul>
                        <li>❤️ Favorit Icon (Red Heart)</li>
                        <li>🛒 Keranjang Icon (Blue Cart) with Badge</li>
                        <li>📋 History Icon (Green Clipboard)</li>
                    </ul>
                    
                    <hr>
                    
                    <h4>Test Cart Functionality</h4>
                    <button class="btn btn-primary" onclick="addToCart(1, 1)">
                        Test Add to Cart
                    </button>
                    
                    <button class="btn btn-success" onclick="updateCartCount()">
                        Test Update Badge
                    </button>
                    
                    <button class="btn btn-warning" onclick="testCart()">
                        Full Cart Test
                    </button>
                    
                    <hr>
                    
                    <h4>Debug Info</h4>
                    <div id="debug-output">
                        <p><strong>Current User:</strong> {{ auth()->check() ? auth()->user()->name : 'Guest' }}</p>
                        <p><strong>Session ID:</strong> {{ session()->getId() }}</p>
                        <p><strong>Cart Items:</strong> {{ json_encode(session()->get('cart', [])) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Test function specific to this page
function testPageCart() {
    console.log('Testing from test page...');
    
    // Test direct AJAX
    fetch('/peminjaman/cart/count')
        .then(response => response.json())
        .then(data => {
            document.getElementById('debug-output').innerHTML += 
                '<p><strong>Cart Count Response:</strong> ' + JSON.stringify(data) + '</p>';
        })
        .catch(error => {
            document.getElementById('debug-output').innerHTML += 
                '<p><strong>Cart Count Error:</strong> ' + error.message + '</p>';
        });
}

document.addEventListener('DOMContentLoaded', function() {
    testPageCart();
});
</script>
@endsection
