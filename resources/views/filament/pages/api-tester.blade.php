<x-filament::page>
    <div class="prose dark:prose-invert max-w-none">
        <h2>API Tester</h2>
        <p>Use the header action button above to send a sample request to a public API. The response will also render below.</p>
    </div>

    <div class="mt-6">
        <x-filament::section>
            <x-slot name="heading">Latest Response</x-slot>
            <x-slot name="description">
                The most recent API response is shown in formatted JSON for readability.
            </x-slot>

            @if ($this->responseJson)
                <div class="space-y-3">
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        Status: {{ $this->responseStatus ?? 'N/A' }}
                    </div>
                    <div class="fi-in-code" x-data="{ copied: false }"
                        x-on:click="
                            window.navigator.clipboard.writeText(@js($this->responseJson));
                            copied = true;
                            $tooltip('Copied JSON to clipboard', { theme: $store.theme, timeout: 2000 });
                        "
                        style="cursor: pointer;">
                        @php
                            $phiki = new \Phiki\Phiki();
                            $highlighted = $phiki->codeToHtml(
                                is_array($this->responseState)
                                    ? json_encode($this->responseState, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
                                    : $this->responseJson,
                                \Phiki\Grammar\Grammar::Json,
                                [
                                    'light' => \Phiki\Theme\Theme::GithubLight,
                                    'dark' => \Phiki\Theme\Theme::GithubDarkHighContrast,
                                ],
                            );
                        @endphp
                        {!! $highlighted !!}
                    </div>
                </div>
            @else
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    No response yet. Click "Send Hypersender Request" to fetch data.
                </div>
            @endif
        </x-filament::section>
    </div>
</x-filament::page>
