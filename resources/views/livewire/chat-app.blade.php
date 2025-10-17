<div class="flex flex-col h-screen max-w-4xl mx-auto">
    {{-- Header --}}
    <div class="flex-shrink-0 p-6 border-b">
        <flux:heading size="xl" level="1">{{ __('Gemini API Chat') }}</flux:heading>
        <flux:subheading size="lg" class="mt-2">{{ __('Chat with AI Assistant') }}</flux:subheading>
    </div>

    {{-- Chat Messages Area --}}
    <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50">
        @forelse($history as $item)
            {{-- User Message --}}
            <div class="flex justify-end">
                <div class="max-w-[70%] bg-blue-600 text-white rounded-lg p-4 shadow">
                    <div class="font-semibold text-sm mb-1">{{ auth()->user()->name }}</div>
                    <p class="text-sm">{{ $item['content'] }}</p>
                </div>
            </div>

            {{-- AI Response --}}
            <div class="flex justify-start">
                <div class="max-w-[70%] bg-white rounded-lg p-4 shadow border">
                    <div class="font-semibold text-sm mb-1 text-blue-600">AI Assistant</div>
                    <p class="text-sm text-gray-700">{{ $item['response'] }}</p>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-400 mt-8">
                <p>{{ __('No messages yet. Start a conversation!') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Input Form --}}
    <div class="flex-shrink-0 p-6 bg-white border-t shadow-lg">
        <form wire:submit="submit" class="flex gap-3">
            <div class="flex-1">
                <flux:textarea
                    label="Prompt"
                    placeholder="Type your message here..."
                    wire:model="prompt"
                    rows="2"
                />
            </div>
            <div class="flex items-end">
                <flux:button type="submit" variant="primary">
                    {{ __('Send') }}
                </flux:button>
            </div>
        </form>
    </div>
</div>
