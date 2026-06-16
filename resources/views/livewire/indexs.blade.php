<div>

<body>
    <!-- Навигационная панель -->
    <section class="bac_fon" style="background: url('img/fon_for_form.jpg')">
<x-nav/>
        <!-- Форма для заполнения -->
        <section class="form-section">
        <h2>Выберите маршрут</h2>
            <form class="ticket-form">
                <div class="input-group">
                    <label for="from">Откуда</label>
                    <input type="text" wire:model.live="search_1" id="search_1" placeholder="Введите город">
                </div>
                <div class="input-group">
                    <label for="to">Куда</label>
                    <input type="text" wire:model.live="search_2" id="search_2" placeholder="Введите город">
                </div>
                <div class="input-group">
                    <label for="date">Дата</label>
                    <input type="date" wire:model.live="date" id="date">
                </div>
            </form>
        </section>
    </section>
   
    <!-- Результаты поиска -->
    <section  class="sorting-section">
        <div style="margin-top: 1rem"  class="sorting">
            <label   for="sort">Фильтровать по:</label>
            <select style="width:15rem" wire:model.live="orderBy" id="orderBy">
                <option value="departure_time">По времени отправления</option>
                <option value="arrival_time">По времени прибытия</option>
                <option value="amount">По цене</option>
            </select>

            <label   for="sort">Сортировать:</label>
            <select style="width:15rem" wire:model.live="orderDirection" id="orderDirection">
                <option value="asc">По возрастанию</option>
                <option value="desc">По убыванию</option>
            </select>
        </div>


        
        <h3>Фильтр по цене</h3>
        <div class="price-filter">
            <label for="price-min">Мин. цена:</label>
            <input type="number" id="price_min" wire:model.live="price_min" placeholder="0" min="0" step="100">
            
            <label for="price-max">Макс. цена:</label>
            <input type="number" wire:model.live="price_max" id="price_max" placeholder="5000" min="0" step="100">
            
        </div>
    </section>
    
    <!-- Список рейсов -->
    <section class="results-section">
        <h2>Рейсы</h2>
        <div class="slots">

        @forelse ($tripes as $trip)
        <div class="slot" data-departure="15:00" data-arrival="18:30" data-duration="210" data-price="1200">
                <h3>{{$city_1}}->{{$city_2}}</h3>
                <p><span class="label">Отправление:</span> {{$trip->departure_time}}</p>
                <p><span class="label">Прибытие:</span> {{$trip->arrival_time}}</p>
                <p><span class="label">Время в пути:</span> {{gmdate("H:i:s", abs(strtotime($trip->arrival_time)-strtotime($trip->departure_time)))}}</p>
                <p><span class="label">Цена:</span> <span class="price">{{$trip->amount}} ₽</span></p>
                <button wire:click="book({{$trip->trip_id}})" class="book-button">Забронировать</button>
            </div>

@empty
<p>Ничего не найдено</p>

        @endforelse


        </div>
        
    </section>
    


    @if($bus)
    
<div class="modal" style="display: block;">
<button style="margin-left: 23rem" wire:click="exit()" class="close">x</button>
<div class="seats-container">




<?$i=0;?>

@foreach ($bus as $key=>$b)

<?
if($b->is_available){
   $nameclass='seat';
}else{
   $nameclass='seat booked';
}
?>

@if($i<=4&&$i!=2)

<button wire:click="setActive_({{$b->id}})" id="{{$b->id}}" class="{{ $nameclass }} {{ in_array($b->id,$selectedSeatId) ? 'selected' : '' }}">{{$b->number_seat}}</button>

<?$i++;?>
@endif

@if($i==2)
<div style="grid-column: span 1; background: transparent;"></div>
<?$i++;?> 
@endif


@if($i==5)
<?$i=0;?>

@endif



@endforeach



</div>
<a wire:click="block" class="book-button" >Оплатить</a>
<button style="margin-top: 1rem" wire:click="setActiveOff()" class="">Сбросить</button>
</div>

@endif



</body>

</div>
