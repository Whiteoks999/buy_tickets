<div>


    
<x-nav/>


    <div style=" margin: 20px auto; padding: 10px; background: rgba(255, 255, 255, 0.75); border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);" >
        <h1>Мои поездки</h1>
        <div class="filters">
            <label for="period-select">Период:</label>
            <select wire:model.live="period" id="period" >
                <option value="{{date("2000-01-01 00:00:00")}}">Все</option>
                <option value="{{date("Y-m-d h:m:s", strtotime("-7 days"))}}">За неделю</option>
                <option value="{{date("Y-m-d h:m:s", strtotime("-31 days"))}}">За месяц</option>
                <option value="{{date("Y-m-d h:m:s", strtotime("-1 years"))}}">За год</option>
            </select>
        
            <label for="sort-select">Фильтровать по:</label>
            <select wire:model.live="orderBy" id="orderBy" style="width: 20rem">
                <option value="trips.departure_time">По времени отправления</option>
                <option value="trips.arrival_time">По времени прибытия</option>
                <option value="prices.amount">По цене</option>
            </select>

            <label for="sort-select">Сортировать:</label>
            <select wire:model.live="orderDirection" id="orderDirection" style="width: 20rem">
                <option value="asc">По возрастанию</option>
                <option value="desc">По убыванию</option>
            </select>
        </div>
        
        <div id="trip-cards" class="trip-cards" style="background: url('img/fon_for_form.jpg'); padding-top:2rem; padding-bottom:2rem">
        
        @forelse ($bookings as $booking)
        <div class="card">
                <h2>{{$booking->trip->route->departure_city}}->{{$booking->trip->route->arrival_city}}</h2>
                <p>Отправление: {{$booking->trip->departure_time}}</p>
                <p>Прибытие: {{$booking->trip->arrival_time}}</p>
                <p>Номер автобуса: {{$booking->trip->bus->bus_number}}</p>
                <p>Место: {{$booking->seat->number_seat}}</p>
                <p>Цена билета: {{$booking->trip->price->amount}} {{$booking->trip->price->currency}}</p>
            </div>

@empty
<p>Ничего не найдено</p>

        @endforelse
           
        </div>
        <div>
        <?if(!empty($bookings)):?>
{{$bookings->links()}}
<?endif?></div>
    </div>



</div>
