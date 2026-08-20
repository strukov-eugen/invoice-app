<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RuntimeException;

class InvoiceLoadTest extends Command
{
    protected $signature = 'invoices:load-test
        {--users=100 : Number of concurrent users}
        {--requests=1000 : Total number of HTTP requests}
        {--url=http://nginx/api/invoices : API URL}
        {--search=Inc : Search query}
        {--sort=gross_amount : Sort field}
        {--direction=desc : Sort direction}
        {--page=1 : Page number}
        {--per_page=10 : Items per page}
        {--timeout=30 : Request timeout in seconds}';

    protected $description = 'Run concurrent HTTP load test against the invoices API';

    /**
     * @var array<int, float>
     */
    private array $durations = [];

    private int $successfulRequests = 0;

    private int $failedRequests = 0;

    private int $totalRequests = 0;

    private float $startedAt = 0.0;

    public function handle(): int
    {
        $concurrency = max(
            1,
            (int) $this->option('users'),
        );

        $totalRequests = max(
            1,
            (int) $this->option('requests'),
        );

        $timeout = max(
            1,
            (int) $this->option('timeout'),
        );

        $baseUrl = (string) $this->option('url');

        $url = $this->buildUrl($baseUrl);

        if (! extension_loaded('curl')) {
            $this->error(
                'PHP cURL extension is not loaded.',
            );

            return self::FAILURE;
        }

        $this->totalRequests = $totalRequests;

        $this->info('Invoice API load test');
        $this->newLine();

        $this->line(
            "URL: {$url}",
        );

        $this->line(
            "Concurrent users: {$concurrency}",
        );

        $this->line(
            "Total requests: {$totalRequests}",
        );

        $this->line(
            "Timeout: {$timeout}s",
        );

        $this->newLine();

        $this->startedAt = microtime(true);

        $this->runLoadTest(
            $url,
            $concurrency,
            $totalRequests,
            $timeout,
        );

        $totalDuration =
            microtime(true) - $this->startedAt;

        $this->printResults(
            $totalDuration,
        );

        return $this->failedRequests > 0
            ? self::FAILURE
            : self::SUCCESS;
    }

    private function buildUrl(
        string $baseUrl,
    ): string {
        $separator = str_contains(
            $baseUrl,
            '?',
        )
            ? '&'
            : '?';

        $query = http_build_query([
            'search' => $this->option('search'),
            'sort' => $this->option('sort'),
            'direction' => $this->option('direction'),
            'page' => $this->option('page'),
            'per_page' => $this->option('per_page'),
        ]);

        return $baseUrl
            . $separator
            . $query;
    }

    private function runLoadTest(
        string $url,
        int $concurrency,
        int $totalRequests,
        int $timeout,
    ): void {
        $multiHandle = curl_multi_init();

        if ($multiHandle === false) {
            throw new RuntimeException(
                'Unable to initialize cURL multi handle.',
            );
        }

        $nextRequest = 0;

        $activeHandles = [];

        try {
            while (
                $nextRequest < $totalRequests
                || count($activeHandles) > 0
            ) {
                while (
                    $nextRequest < $totalRequests
                    && count($activeHandles) < $concurrency
                ) {
                    $requestNumber = ++$nextRequest;

                    $handle = $this->createHandle(
                        $url,
                        $timeout,
                    );

                    $activeHandles[
                        (int) $handle
                    ] = [
                        'handle' => $handle,
                        'request' => $requestNumber,
                        'started_at' => microtime(true),
                    ];

                    curl_multi_add_handle(
                        $multiHandle,
                        $handle,
                    );
                }

                do {
                    $status = curl_multi_exec(
                        $multiHandle,
                        $running,
                    );
                } while (
                    $status === CURLM_CALL_MULTI_PERFORM
                );

                $this->processCompletedRequests(
                    $multiHandle,
                    $activeHandles,
                );

                if (
                    $running > 0
                    && count($activeHandles) > 0
                ) {
                    $selected = curl_multi_select(
                        $multiHandle,
                        1.0,
                    );

                    if ($selected === -1) {
                        usleep(1000);
                    }
                }
            }
        } finally {
            foreach ($activeHandles as $item) {
                $handle = $item['handle'];

                curl_multi_remove_handle(
                    $multiHandle,
                    $handle,
                );

                curl_close($handle);
            }

            curl_multi_close($multiHandle);
        }
    }

    /**
     * @return \CurlHandle
     */
    private function createHandle(
        string $url,
        int $timeout,
    ) {
        $handle = curl_init($url);

        if ($handle === false) {
            throw new RuntimeException(
                'Unable to initialize cURL handle.',
            );
        }

        curl_setopt_array($handle, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => $timeout,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_HTTPGET => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Connection: keep-alive',
            ],
        ]);

        return $handle;
    }

    /**
     * @param array<int, array{
     *     handle: \CurlHandle,
     *     request: int,
     *     started_at: float
     * }> $activeHandles
     */
    private function processCompletedRequests(
        $multiHandle,
        array &$activeHandles,
    ): void {
        while (
            $info = curl_multi_info_read(
                $multiHandle,
            )
        ) {
            $handle = $info['handle'];

            $handleId = (int) $handle;

            if (! isset($activeHandles[$handleId])) {
                continue;
            }

            $requestInfo =
                $activeHandles[$handleId];

            $duration =
                microtime(true)
                - $requestInfo['started_at'];

            $httpCode =
                curl_getinfo(
                    $handle,
                    CURLINFO_HTTP_CODE,
                );

            $curlError =
                curl_error($handle);

            $this->durations[] = $duration;

            if (
                $info['result'] === CURLE_OK
                && $httpCode >= 200
                && $httpCode < 300
            ) {
                $this->successfulRequests++;
            } else {
                $this->failedRequests++;

                $errorMessage =
                    $curlError !== ''
                        ? $curlError
                        : "HTTP {$httpCode}";

                $this->warn(
                    sprintf(
                        'Request #%d failed: %s',
                        $requestInfo['request'],
                        $errorMessage,
                    ),
                );
            }

            curl_multi_remove_handle(
                $multiHandle,
                $handle,
            );

            curl_close($handle);

            unset(
                $activeHandles[$handleId],
            );
        }
    }

    private function printResults(
        float $totalDuration,
    ): void {
        sort($this->durations);

        $average =
            $this->calculateAverage(
                $this->durations,
            );

        $p50 =
            $this->percentile(
                $this->durations,
                50,
            );

        $p95 =
            $this->percentile(
                $this->durations,
                95,
            );

        $p99 =
            $this->percentile(
                $this->durations,
                99,
            );

        $rps =
            $totalDuration > 0
                ? $this->totalRequests / $totalDuration
                : 0;

        $this->newLine();

        $this->info('Results');

        $this->table(
            [
                'Metric',
                'Value',
            ],
            [
                [
                    'Total requests',
                    $this->totalRequests,
                ],
                [
                    'Successful',
                    $this->successfulRequests,
                ],
                [
                    'Failed',
                    $this->failedRequests,
                ],
                [
                    'Total time',
                    sprintf(
                        '%.3f s',
                        $totalDuration,
                    ),
                ],
                [
                    'Requests/sec',
                    sprintf(
                        '%.2f',
                        $rps,
                    ),
                ],
                [
                    'Average',
                    sprintf(
                        '%.2f ms',
                        $average * 1000,
                    ),
                ],
                [
                    'P50',
                    sprintf(
                        '%.2f ms',
                        $p50 * 1000,
                    ),
                ],
                [
                    'P95',
                    sprintf(
                        '%.2f ms',
                        $p95 * 1000,
                    ),
                ],
                [
                    'P99',
                    sprintf(
                        '%.2f ms',
                        $p99 * 1000,
                    ),
                ],
            ],
        );
    }

    /**
     * @param array<int, float> $values
     */
    private function calculateAverage(
        array $values,
    ): float {
        if ($values === []) {
            return 0.0;
        }

        return array_sum($values)
            / count($values);
    }

    /**
     * @param array<int, float> $values
     */
    private function percentile(
        array $values,
        float $percentile,
    ): float {
        if ($values === []) {
            return 0.0;
        }

        $index =
            (
                $percentile
                / 100
            )
            * (count($values) - 1);

        $lower = (int) floor($index);
        $upper = (int) ceil($index);

        if ($lower === $upper) {
            return $values[$lower];
        }

        $weight = $index - $lower;

        return $values[$lower]
            * (1 - $weight)
            + $values[$upper]
            * $weight;
    }
}
