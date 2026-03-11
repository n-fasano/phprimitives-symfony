<?php

namespace Fasano\PHPrimitives\Symfony;

use Fasano\PHPrimitives\Contract\Primitive;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class PrimitiveDenormalizer implements DenormalizerInterface
{
    /**
     * @template T of Primitive
     * 
     * @param class-string<T> $type
     * 
     * @return T
     */
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): object
    {
        return $type::construct($data);
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \in_array(Primitive::class, class_implements($type) ?: []);
    }

    public function getSupportedTypes(?string $format): array
    {
        return ['object' => true]; // Support objects, do cache 'supportsDenormalization'
    }
}