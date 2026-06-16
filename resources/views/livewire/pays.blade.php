<div>
<!DOCTYPE html>

<body>

    <x-nav/>

    @if($timer)
    <div style="padding-top: 1rem; text-align: center" id="content">
        @yield('content')
    </div>

    <div style="padding-top: 1rem; text-align: center" id="timer">
        @yield('timer')
    </div>
    @endif
    @if($confirm)
    <section class="payment-section">
        <h2>Оплата</h2>
        <form class="payment-form">
            <div class="input-group">
                <label for="card-number">Номер карты</label>
                <input type="text" wire:model.live="number" id="card-number" placeholder="Введите номер карты">
                @error("number") <p class="text-red-500 p-2">{{$message}}</p>  @enderror
            </div>
            <div class="input-group">
                <label for="card-expiry">Срок действия</label>
                <input type="month" wire:model.live="expiration_date" id="card-expiry">
                @error("expiration_date") <p class="text-red-500 p-2">{{$message}}</p>  @enderror
            </div>
            <div class="input-group">
                <label for="card-cvv">CVV</label>
                <input type="password" wire:model.live="cvv" id="card-cvv" placeholder="Введите CVV">
                @error("cvv") <p class="text-red-500 p-2">{{$message}}</p>  @enderror
            </div>
            <a wire:click="sendData" class="book-button">Оплатить</a>
            <a href="indexs" >Вернуться</a>
        </form>
    </section>
@endif

@if($isback)

    

<div style="margin-left: auto; margin-right: auto; padding-top: 1rem; " class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
    
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">{{$message}}</h5>
   

    <a href="indexs" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
    Вернуться
        <svg class="rtl:rotate-180 w-3.5 h-3.5 ms-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
        </svg>
    </a>
</div>


@endif

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>

@livewireScripts
@stack('scripts')
@push('scripts')


<script>

  const date = new Date("<?echo $dateBooking->booking_time?>");

  date.setMinutes(date.getMinutes() + 5); 
var flag=true;
  function mytimer() {
        const timer = setInterval(() => {
        const now = new Date();
        const timeDifference = date-now;
        const totalSeconds = Math.floor(timeDifference / 1000);
        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;

        const remainingMinutes = minutes % 60;
        const timerElement = document.getElementById('timer');
        if(timeDifference <= 0){
            clearInterval(timer);
            timerElement.innerHTML = `Время ожидания вышло!`;
            if(flag){
                sendData(false);
                flag=false;
            }
            
        }else
        timerElement.innerHTML = `${"0"+remainingMinutes}:${seconds>=10? seconds: "0"+seconds}`;
    }, 1000);

    }


    function sendData(data) {
        fetch('Pays', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ data: data })
        })
        .then(response => response.json())
        .then(data => {
            console.log(data); // Обработка ответа
        })
        .catch(error => {
            console.error('Ошибка:', error);
        });
    }

    
    $(document).ready(function(){
        mytimer();   
        setInterval('mytimer()',1000);  
    });  

    
</script>
@endpush
</body>
</html>
</div>

<!--

<div>
<div>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('users')}}">Пользователи</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('routes')}}">Маршруты</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('schedules')}}">Расписания</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('prices')}}">Цены</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('buses')}}">Автобусы</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('tripes')}}">Поездки</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('seats')}}">Места</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('bookings')}}">Брони</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('tickets')}}">Билеты</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('payments')}}">Платежи</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('payment_cards')}}">Банковские карты</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('indexs')}}">Главная</a>
<a class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" href="{{url('pays')}}">Оплата</a>
</div>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayTicket</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
     @yield('content')
      <nav class="navbar">
        <div class="navbar-left">
            <div class="logo">
                <img src="img/logo.jpg" alt="" class="logo-img">
                <span>Tibus</span>
            </div>
        </div>
        <div class="navbar-right">
            <a href="#" class="navbar-link">Билеты</a>
            <div class="profile">
                <img src="img/ava.jpg" alt="Профиль" class="profile-img">
                <span class="profile-name">Name User</span>
            </div>
        </div>
    </nav>
    <div id="content"></div>


    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    
    
    @livewireScripts
    @stack('scripts')
    @push('scripts')

    <script>  
        function timer(){   
        console.log("sss");
        $.ajax({   
            url: "{{ asset('timer.php') }},   
            cache: false,   
            success: function(html){   
                $("#content").html(html);   
            }   
        });   
    }   
    console.log("ddd");
    $(document).ready(function(){
        timer();   
        setInterval('timer()',1000);   
    });   
    console.log("sss"); 
</script>
@endpush

</body>

</div>

