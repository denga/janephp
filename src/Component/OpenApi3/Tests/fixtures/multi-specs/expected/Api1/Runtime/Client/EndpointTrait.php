<?php

namespace Jane\Component\OpenApi3\Tests\Expected\Api1\Runtime\Client;

use Psr\Http\Message\ResponseInterface;
use Symfony\Component\Serializer\SerializerInterface;
trait EndpointTrait
{
    abstract protected function transformResponseBody(ResponseInterface $response, SerializerInterface $serializer, ?string $contentType = null);
    public function parseResponse(ResponseInterface $response, SerializerInterface $serializer, string $fetchMode = Client::FETCH_OBJECT)
    {
        $contentType = $response->hasHeader('Content-Type') ? current($response->getHeader('Content-Type')) : null;
        return $this->transformResponseBody($response, $serializer, $contentType);
    }
    protected function flattenMultipartFormParameters(array $data, string $prefix = ''): array
    {
        $flattened = [];
        foreach ($data as $key => $value) {
            $fieldName = $this->buildMultipartFieldName($prefix, (string) $key);
            if (is_array($value)) {
                $flattened += $this->flattenMultipartFormParameters($value, $fieldName);
                continue;
            }
            $flattened[$fieldName] = $this->normalizeMultipartScalarValue($value);
        }
        return $flattened;
    }
    private function buildMultipartFieldName(string $prefix, string $key): string
    {
        if ('' === $prefix) {
            return $key;
        }
        return $prefix . '[' . $key . ']';
    }
    private function normalizeMultipartScalarValue(mixed $value): mixed
    {
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        return $value;
    }
}