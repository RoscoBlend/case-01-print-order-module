<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Мои заказы
            </h2>

            <a href="{{ route('orders.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-md">
                Новый заказ
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if ($orders->isEmpty())

                        <p class="text-gray-600">
                            У вас пока нет заказов.
                        </p>

                    @else

                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse">

                                <thead>
                                    <tr class="border-b">
                                        <th class="text-left p-2">№</th>
                                        <th class="text-left p-2">Продукция</th>
                                        <th class="text-left p-2">Тираж</th>
                                        <th class="text-left p-2">Формат</th>
                                        <th class="text-left p-2">Материал</th>
                                        <th class="text-left p-2">Статус</th>
                                        <th class="text-left p-2">Макет</th>
                                        <th class="text-left p-2">Дата</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($orders as $order)

                                        <tr class="border-b">

                                            <td class="p-2">
                                                {{ $order->id }}
                                            </td>

                                            <td class="p-2">
                                                {{ $order->product_type }}
                                            </td>

                                            <td class="p-2">
                                                {{ $order->quantity }}
                                            </td>

                                            <td class="p-2">
                                                {{ $order->format }}
                                            </td>

                                            <td class="p-2">
                                                {{ $order->material }}
                                            </td>

                                            <td class="p-2">
                                                <form
                                                    action="{{ route('orders.update-status', $order) }}"
                                                    method="POST"
                                                    class="flex items-center gap-2"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <select
                                                        name="status"
                                                        class="border-gray-300 rounded-md text-sm"
                                                    >
                                                        <option value="new" @selected($order->status === 'new')>
                                                            Новый
                                                        </option>

                                                        <option value="in_progress" @selected($order->status === 'in_progress')>
                                                            В работе
                                                        </option>

                                                        <option value="ready" @selected($order->status === 'ready')>
                                                            Готов
                                                        </option>

                                                        <option value="cancelled" @selected($order->status === 'cancelled')>
                                                            Отменён
                                                        </option>
                                                    </select>

                                                    <button
                                                        type="submit"
                                                        class="px-3 py-1 bg-gray-800 text-white rounded-md text-sm"
                                                    >
                                                        Сохранить
                                                    </button>
                                                </form>
                                            </td>

                                            <td class="p-2">
                                                @if ($order->layout_path)

                                                    <a
                                                        href="{{ asset('storage/' . $order->layout_path) }}"
                                                        target="_blank"
                                                        class="text-blue-600 hover:underline"
                                                    >
                                                        Открыть макет
                                                    </a>

                                                @else

                                                    <span class="text-gray-400">
                                                        Нет файла
                                                    </span>

                                                @endif
                                            </td>

                                            <td class="p-2">
                                                {{ $order->created_at->format('d.m.Y H:i') }}
                                            </td>

                                        </tr>

                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
