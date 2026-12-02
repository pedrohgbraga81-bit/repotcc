<!-- Main Header-->
    <header class="main-header">
        <!-- Menu Wave -->
        <div class="menu_wave"></div>

        <!-- Main box -->
        <div class="main-box">
            <div class="menu-box">
                <div class="logo"><a href="{{ route('home') }}"><img src="{{ asset('davilla/images/logoSara.png') }}" alt="Logo do projeto S.A.R.A." title="S.A.R.A."></a></div>

                <!--Nav Box-->
                <div class="nav-outer clearfix">
                    <!-- Main Menu -->
                    <nav class="main-menu navbar-expand-md navbar-light">
                        <div class="collapse navbar-collapse clearfix" id="navbarSupportedContent">
                            <ul class="navigation menu-left clearfix">
                                
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li class="dropdown"><a href="{{ route('cardapio.index') }}">Cardápio</a>
                                    <ul>
                                       @forelse($lista as $linha)
                                        <li><a href="{{ route('cardapio.categoria',$linha->id_categoria) }}">{{ $linha->nome_categoria }}</a></li>
                                        @empty
                                        <li>Nenhuma Categoria</li>
                                        @endforelse
                                    </ul>
                                </li>
                            </ul>

                            <ul class="navigation menu-right clearfix">
                                <li><a href="{{ route('pedidos') }}">Pedidos</a></li>
                                <li><a href="{{ asset('contato') }}">Contato</a></li>


                            </ul>
                        </div>
                    </nav>
                    <!-- Main Menu End-->

                    

                    <div class="outer-box clearfix">
                        <!-- Shoppping Car -->
                        <div class="cart-btn">
                            
                            <a href="shopping-cart.html"><i class="icon flaticon-commerce"></i> <span class="count">2</span></a>

                            <div class="shopping-cart">
                                <ul class="shopping-cart-items">
                                    <li class="cart-item">
                                        <img src="{{ asset('davilla/images/shopping-cart/shopping-cart-1.png') }}" alt="#" class="thumb" />
                                        <span class="item-name">Birthday Cake</span>
                                        <span class="item-quantity">1 x <span class="item-amount">$84.00</span></span>
                                        <a href="shop-single.html" class="product-detail"></a>
                                        <button class="remove-item"><span class="fa fa-times"></span></button>
                                    </li>

                                    <li class="cart-item">
                                        <img src="{{ asset('davilla/images/shopping-cart/shopping-cart-2.png') }}" alt="#" class="thumb"  />
                                        <span class="item-name">French Macaroon</span>
                                        <span class="item-quantity">1 x <span class="item-amount">$13.00</span></span>
                                        <a href="shop-single.html" class="product-detail"></a>
                                        <button class="remove-item"><span class="fa fa-times"></span></button>
                                    </li>
                                </ul>

                                <div class="cart-footer">
                                    <div class="shopping-cart-total"><strong>Subtotal:</strong> $97.00</div>
                                    <a href="cart.html" class="theme-btn">View Cart</a>
                                    <a href="checkout.html" class="theme-btn">Checkout</a>
                                </div>
                            </div> <!--end shopping-cart -->
                        </div>

                        <!-- Botão Admin -->
                        <div class="search-box">
                            <a href="{{ route('admin.login') }}">
                                <img src="{{ asset('davilla/images/img/admin.png') }}" alt="Painel ADMIN">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Header  -->
        <div class="sticky-header">
            <div class="auto-container clearfix">
                <!--Logo-->
                <div class="logo">
                    <a href="{{ route('home') }}" title="S.A.R.A."><img src="{{ asset('davilla/images/logoSara.png') }}" alt="Logo do projeto S.A.R.A."></a>
                </div>

                <!--Nav Outer-->
                <div class="nav-outer">
                    <!-- Main Menu -->
                    <nav class="main-menu">
                        <!--Keep This Empty / Menu will come through Javascript-->
                    </nav><!-- Main Menu End-->
                </div>
            </div>
        </div><!-- End Sticky Menu -->

        <!-- Mobile Header -->
        <div class="mobile-header">
            <div class="logo"><a href="{{ route('home') }}"><img src="{{ asset('davilla/images/logoSaraDeitada.png') }}" alt="Logo do projeto S.A.R.A." title="S.A.R.A."></a></div>

            <!--Nav Box-->
            <div class="nav-outer clearfix">
                <!--Keep This Empty / Menu will come through Javascript-->
            </div>
        </div>

        <!-- Mobile Menu  -->
        <div class="mobile-menu">            
            <nav class="menu-box">
                <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{ asset('davilla/images/logoSaraDeitada.png') }}" alt="Logo do projeto S.A.R.A." title="S.A.R.A."></a></div>
                <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
            </nav>
        </div><!-- End Mobile Menu -->

    </header>
    <!--End Main Header -->