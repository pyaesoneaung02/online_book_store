@extends('User.layout.master')

@section('content')
    <div class="cart-page">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="cart-page-inner">
                        <div class="table-responsive">
                            @if (count($cart) != 0)
                                <table class="table table-bordered" id="productTable">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Remove</th>
                                        </tr>
                                    </thead>

                                    <tbody class="align-middle">
                                        <input type="hidden" id="userId" value="{{Auth::user()->id}}">
                                        @foreach ($cart as $item)
                                            <tr>
                                                <td>
                                                    <div class="img">
                                                        <a href="#"><img src="{{ asset('product/' . $item->photo) }}"
                                                                alt="Image"></a>
                                                        <p>{{ $item->name }}</p>
                                                    </div>
                                                </td>
                                                <td class="price">{{ $item->price }}$</td>
                                                <td>
                                                    <div class="qty">
                                                        <button class="btn-minus"><i class="fa fa-minus"></i></button>
                                                        <input type="text" class="quantity" value="{{ $item->qty }}">
                                                        <button class="btn-plus"><i class="fa fa-plus"></i></button>
                                                    </div>
                                                </td>
                                                <td class="total">{{ $item->price * $item->qty }}$</td>
                                                <td>

                                                    <input type="hidden" class="productId" value="{{ $item->product_id }}">
                                                    <a href="{{ route('product#cartDelete', $item->cart_id) }}"><button><i
                                                                class="fa fa-trash"></i></button></a>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>


                                </table>
                            @else
                                <h1 class="text-danger">There is no cart!!</h1>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cart-page-inner">
                        <div class="row">
                            <div class="col-md-12">

                            </div>
                            <div class="col-md-12">
                                <div class="cart-summary">
                                    <div class="cart-content">
                                        <h1>Cart Summary</h1>
                                        <p>Sub Total<span id="subTotal">${{ $total }}</span></p>
                                        <p>Shipping Cost<span>$10</span></p>
                                        <h2>Grand Total<span id="finalTotal">${{ $total + 10 }}</span></h2>
                                    </div>
                                    @if (count($cart) != 0)


                                                <div class="cart-btn">
                                                    <button id="check-out">Checkout</button>
                                                </div>

                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('jquery-section')
    <script>
        $(document).ready(function() {
            //plus btn click
            $('.btn-plus').click(function() {
                $parentNode = $(this).parents("tr");
                $price = $parentNode.find(".price").text().replace("$", "");
                $qty = $parentNode.find(".quantity").val();
                $totalAmt = $price * $qty;
                $parentNode.find(".total").text($totalAmt + " $ ");
                finalCalculation();



            })
            //minus btn click
            $('.btn-minus').click(function() {
                $parentNode = $(this).parents("tr");
                $price = $parentNode.find(".price").text().replace("$", "");
                $qty = $parentNode.find(".quantity").val();
                $totalAmt = $price * $qty;
                $parentNode.find(".total").text($totalAmt + " $ ");
                finalCalculation();

            })

            function finalCalculation() {
                $total = 0;
                $('#productTable tbody tr').each(function(index, item) {
                    $total += Number($(item).find('.total').text().replace("$", ""))



                })
                $('#subTotal').html(` ${$total}$ `)
                $('#finalTotal').html(`${$total + 5000}$`)

            }


            //checkout
            $('#check-out').click(function() {
                $orderList = [];
                $userId = $('#userId').val();
                $orderCode = "CL-POS" + Math.floor(Math.random()* 1000000)
                $totalAmount = $('#finalTotal').text().replace("$","") * 1;
                $('#productTable tbody tr').each(function(index, row) {
                    $productId = $(row).find(".productId").val();
                    $qty = $(row).find(".quantity").val();

                    $orderList.push({
                        'user_id' : $userId,
                        'product_id' : $productId,
                        'qty' : $qty,
                        'order_code' : $orderCode,
                        'total_amount' : $totalAmount
                    })
                })

               $.ajax({
                type : 'get',
                url : '/cart/temp/',
                data : Object.assign({},$orderList),
                dataType : 'json',
                success : function(res){
                   if(res.status == 'success'){
                    location.href = 'payment/user'
                   }
                }
               })

            })

        })
    </script>
@endsection
