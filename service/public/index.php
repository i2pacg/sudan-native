<?php

declare(strict_types=1);

use GuzzleHttp\Psr7\ServerRequest;
use Mcp\Schema\Content\TextContent;
use Mcp\Schema\Result\CallToolResult;
use Mcp\Schema\ToolAnnotations;
use Mcp\Server\Server;
use Mcp\Server\Transport\Http\Middleware\CorsMiddleware;
use Mcp\Server\Transport\Http\Middleware\DnsRebindingProtectionMiddleware;
use Mcp\Server\Transport\StreamableHttpTransport;
use SudanNative\Lexicon;

require dirname(__DIR__) . '/vendor/autoload.php';

$server = Server::builder()
    ->setServerInfo('sudan-native', '1.0.0', title: 'Sudan Native')
    ->addTool(
        handler: static function (string $expression): CallToolResult {
            if (!preg_match("/\A[\p{L}\p{M}0-9'’\-]+(?:\h+[\p{L}\p{M}0-9'’\-]+){0,5}\z/u", trim($expression))
                || !preg_match('/\p{L}/u', $expression)) {
                return CallToolResult::error([new TextContent('Use only a word or short expression in Arabic or Latin letters.')]);
            }

            $entries = json_decode(file_get_contents(dirname(__DIR__) . '/expressions.json'), true, flags: JSON_THROW_ON_ERROR);
            $lexicon = new Lexicon($entries);
            $result = [
                'matches' => $lexicon->lookup($expression),
                'containingPhrases' => $lexicon->containingPhrases($expression),
            ];

            return new CallToolResult(
                [new TextContent(json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))],
                structuredContent: $result,
            );
        },
        name: 'lookup_sudanese_expression',
        title: 'Look up a Sudanese expression',
        description: 'Look up a Sudanese Arabic word or complete idiom in the Sudan Native dictionary for meanings, usage and examples. Keep multiword expressions together. Exclude personal details, surrounding messages and documents.',
        annotations: new ToolAnnotations(readOnlyHint: true, destructiveHint: false, idempotentHint: true, openWorldHint: false),
        inputSchema: [
            'type' => 'object',
            'properties' => [
                'expression' => [
                    'type' => 'string', 'minLength' => 1, 'maxLength' => 64,
                    'description' => 'One word or phrase of up to six words, Arabic or Franco, without punctuation.',
                ],
            ],
            'required' => ['expression'],
            'additionalProperties' => false,
        ],
        meta: ['securitySchemes' => [['type' => 'noauth']]],
    )
    ->build();

$hosts = PHP_SAPI === 'cli-server' ? ['localhost', '127.0.0.1'] : ['sudan-native.ibrahimomer.net'];
$response = $server->run(new StreamableHttpTransport(
    ServerRequest::fromGlobals(),
    middleware: [new CorsMiddleware(), new DnsRebindingProtectionMiddleware(allowedHosts: $hosts)],
    maxBodyBytes: 65536,
));

http_response_code($response->getStatusCode());
foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $value) {
        header($name . ': ' . $value, false);
    }
}
header('Cache-Control: no-store');
echo $response->getBody();
