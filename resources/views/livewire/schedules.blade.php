<div>

    <!-- component -->
<section class="container mx-auto p-6 font-mono">
  <div class="w-full mb-8 overflow-hidden rounded-lg shadow-lg">
    <div class="w-full overflow-x-auto">
    <div>
<h2>Фильтры</h2>
<label for="perPage" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Количество элементов на странице</label>
  <select wire:model.live="perPage" id="perPage" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
    <option value="5">5</option>
    <option value="10">10</option>
    <option value="20">20</option>
    <option value="30">30</option>
  </select>


  <label for="orderBy" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Сортировка</label>
  <select wire:model.live="orderBy" id="orderBy" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
    <option value="id">ID</option>
    <option value="route_id">ID маршрута</option>
    <option value="day_of_week">День недели</option>
    <option value="departure_time">Время отправления</option>
    <option value="arrival_time">Время прибытия</option>
  </select>

  <label for="orderDirection" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Направление</label>
  <select wire:model.live="orderDirection" id="orderDirection" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
    <option value="asc">По возрастанию</option>
    <option value="desc">По убыванию</option>
  </select>

  <label for="search" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Поиск по день недели</label>
  <input type="text" wire:model.live="search" id="search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"></>

</div>
      <table class="w-full">
        <thead>
          <tr class="text-md font-semibold tracking-wide text-left text-gray-900 bg-gray-100 uppercase border-b border-gray-600">
            <th class="px-4 py-3">ID маршрута</th>
            <th class="px-4 py-3">День недели</th>
            <th class="px-4 py-3">Время отправления</th>
            <th class="px-4 py-3">Время прибытия</th>
            <th class="px-4 py-3"></th>
          </tr>
        </thead>
        {{$schedules->links()}}
        <tbody class="bg-white">
        @forelse($schedules as $schedule)
          <tr class="text-gray-700">
          <td class="px-4 py-3 text-ms font-semibold border">{{$schedule->route_id}}</td>
            <td class="px-4 py-3 border">
                  <p class="font-semibold text-black">{{$schedule->day_of_week}}</p>
            </td>
            <td class="px-4 py-3 text-ms font-semibold border">{{$schedule->departure_time}}</td>

            <td class="px-4 py-3 text-sm border">{{$schedule->arrival_time}}</td>
            <td class="px-4 py-3 text-xs border">
            @if (!$schedule->deleted_at)
            
            <button type="button" wire:click="update({{$schedule->id}})" class="px-2 py-1 font-semibold leading-tight text-blue-700 bg-blue-100 rounded-sm">Обновить</button>
            <button type="button" wire:click="delete({{$schedule->id}})" class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-sm">Удалить</button>
            @else
            <button type="button" wire:click="restore({{$schedule->id}})" class="px-2 py-1 font-semibold leading-tight text-blue-700 bg-blue-100 rounded-sm">Восстановить</button>
            @endif

            </td>
          </tr>
            @empty
            <p class="text-gray-50">Ничего нет</p>
        @endforelse
        </tbody>
      </table>

      <div>
<h2>Создание</h2>
<form wire:submit.prevent="store">
  @forelse($field as $key=>$fil)

  @if($key!="id"&&$key!="created_at"&&$key!="updated_at"&&$key!="deleted_at")
  <?$type="text"?>
  <label for="perPage" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{$key}}</label>
      <?if($fil=="int"):?>
      <?$type="number"?>
      <?endif;?>
      <?if($fil=="datetime"):?>
      <?$type="datetime-local"?>
      <?endif;?>

  <input id="perPage" type={{$type}} wire:model.live={{$key}} class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
@error($key) <p class="text-red-500 p-2">{{$message}}</p>  @enderror
@endif
@empty
  <p class="text-gray-500">Нет данных для отображения.</p>
  
  @endforelse

  <button type="submit"  class="px-2 py-1 font-semibold leading-tight text-blue-700 bg-blue-100 rounded-sm">{{$namebut}}</button>
  <button type="button" wire:click="cancel"  class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-sm">Отмена</button>

</form>
</div>



    </div>
  </div>
</section>

</div>
