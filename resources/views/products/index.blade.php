@extends('layouts.app')

@section('content')
    
  <style> 
  body {
        background-color: #f8f9fa;
        font-family: 'Poppins', sans-serif;
  }
  .hero-banner {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                    url('{{ asset('images/shop-banner.jpg') }}') center/cover no-repeat;
        height: 20vh;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
        margin-bottom: 40px;
    }

    .hero-banner h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .product-card { 
      border: none;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.2s ease; 
    } 
    .product-card:hover { 
      transform: translateY(-5px); 
    } 
    .category-select { 
      width: 250px; 
      margin-bottom: 20px; 
    } 
    .card-body h5 {
        font-weight: 600;
    }
    .price {
        font-size: 1.1rem;
        color: #198754;
        font-weight: bold;
    }
    .btn-add:hover{
      background: #080646;
      color: whitesmoke;

    }
    .btn-add {
        background: #0d6efd;
        color: white;
        font-weight: 500;
        border-radius: 5px;
        transition: 0.3s;
    }
    .out-of-stock {
        color: red;
        font-weight: bold;
    }
    h3{
      font-size: 1.5em;
      color: green;
      margin: 10px;
    }
  </style> 

 
<div class="hero-banner">
    <h1>Available Products</h1>
    <p>Buy in bulk, save more — everything you need in one place.</p>
</div>
 <div><h3>Select category to view products</h3></div>
  <div class="text-center mb-4"> 
    <form id="categoryForm"> 
      <select name="category" class="form-select category-select" onchange="this.form.submit()"> 
        @foreach($categories as $category) 
          <option  
            value="{{ route('category.products', $category->slug) }}" 
            {{ $category->id == $categoryId ? 'selected' : '' }}> 
            {{ $category->name }} 
          </option> 
        @endforeach 
      </select> 
    </form> 
  </div> 
 
  
  <div class="row"> 
    @forelse($products as $product) 
      <div class="col-md-3 mb-4"> 
        <div class="product-card h-100 text-center bg-white"> 
          <img src="{{ asset('images/'.$product->image) }}" class="card-img-top" alt="{{ $product->name }}"
          style="height:300px; object-fit:cover;">
          <div class="card-body text-center"> 
          <h5 class="mt-2">{{ $product->name }}</h5> 
          <p class="price">Ksh {{ number_format($product->price,2) }}</p> 
          @if ($product->stock > 0)
          <form action="{{route('cart.add',$product->id)}}" method="POST">
            @csrf
            <button type="submit" class="btn btn-add btn-sm"style="margin : 40px;">Add to Cart</button> 
          </form>

          @else
          <p class="out-of-stock">Out of Stock</p>
          
          @endif
          </div>
        </div> 
      </div> 
    @empty 
      <p class="text-center">No products found in this category.</p> 
    @endforelse 
  </div> 
 
  <div class="d-flex justify-content-center"> 
    {{ $products->links() }} 
  </div> 

 
<script> 
  document.querySelector('.category-select').addEventListener('change', function() { 
    window.location.href = this.value; 
  }); 
</script> 
 
@endsection
