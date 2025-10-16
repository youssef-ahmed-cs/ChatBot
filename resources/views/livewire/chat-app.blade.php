<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Gemini API Chat') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage your profile and account settings') }}</flux:subheading>
        <flux:separator variant="subtle"/>
    </div>

{{--    <div>--}}
{{--        @foreach($history as $item)--}}
{{--            <li class="p-2">--}}
{{--                <div class="text-blue-600 font-bold">{{auth()->user()->name}}</div>--}}
{{--                <p><strong>{{ __('User:') }}</strong> {{ $item['content'] }}</p>            </li>--}}
{{--            <li class="p-2">--}}
{{--                <div class="text-blue-600 font-bold">AI:</div>--}}
{{--                <p class="text-gray-500">{{$item['response']}}</p>--}}
{{--            </li>--}}
{{--        @endforeach--}}
{{--    </div>--}}


    <div>
        <form wire:submit="submit">
            <flux:textarea
                lable="Prompt"
                placeholder="Type your prompt here..."
                wire:model="prompt"
            />
            <flux:button type="submit" class="mt-4">{{ __('Send') }}</flux:button>
        </form>
    </div>
</div>
