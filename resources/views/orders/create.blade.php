<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Оформление заказа
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('orders.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-4">
                            <label class="block font-medium mb-1">
                                Тип продукции
                            </label>

                            <select name="product_type"
                                    class="w-full border-gray-300 rounded-md shadow-sm"
                                    required>

                                <option value="">Выберите тип</option>
                                <option value="Визитки">Визитки</option>
                                <option value="Листовки">Листовки</option>
                                <option value="Буклеты">Буклеты</option>
                                <option value="Плакаты">Плакаты</option>
                                <option value="Наклейки">Наклейки</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-1">
                                Тираж
                            </label>

                            <input
                                type="number"
                                name="quantity"
                                min="1"
                                max="100000"
                                value="{{ old('quantity') }}"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-1">
                                Формат
                            </label>

                            <select name="format"
                                    class="w-full border-gray-300 rounded-md shadow-sm"
                                    required>

                                <option value="">Выберите формат</option>
                                <option value="A6">A6</option>
                                <option value="A5">A5</option>
                                <option value="A4">A4</option>
                                <option value="A3">A3</option>
                                <option value="Другой">Другой</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-1">
                                Материал
                            </label>

                            <select name="material"
                                    class="w-full border-gray-300 rounded-md shadow-sm"
                                    required>

                                <option value="">Выберите материал</option>
                                <option value="Офсетная бумага">Офсетная бумага</option>
                                <option value="Мелованная бумага">Мелованная бумага</option>
                                <option value="Картон">Картон</option>
                                <option value="Самоклеящаяся бумага">
                                    Самоклеящаяся бумага
                                </option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium mb-1">
                                Макет
                            </label>

                            <input
                                type="file"
                                name="layout"
                                accept=".pdf,.jpg,.jpeg,.png,.zip"
                                class="w-full"
                            >

                            <p class="text-sm text-gray-500 mt-1">
                                Допустимые форматы: PDF, JPG, PNG, ZIP.
                                Максимальный размер — 10 МБ.
                            </p>
                        </div>

                        <div class="mb-6">
                            <label class="block font-medium mb-1">
                                Комментарий к заказу
                            </label>

                            <textarea
                                name="comment"
                                rows="4"
                                maxlength="2000"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                            >{{ old('comment') }}</textarea>
                        </div>

                        <button
                            type="submit"
                            class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                        >
                            Создать заказ
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
