<?php

namespace Fasano\PHPrimitives\Symfony;

use Fasano\PHPrimitives\Contract\Primitive;
use Fasano\PHPrimitives\Contract\Primitive\BooleanPrimitive;
use Fasano\PHPrimitives\Contract\Primitive\FloatPrimitive;
use Fasano\PHPrimitives\Contract\Primitive\IntegerPrimitive;
use Fasano\PHPrimitives\Contract\Primitive\StringPrimitive;
use InvalidArgumentException;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;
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
        try {
            return $type::construct($data);
        } catch (InvalidArgumentException $exception) {
            $expectedType = match(true) {
                is_a($type, StringPrimitive::class, true)  => 'string',
                is_a($type, IntegerPrimitive::class, true) => 'int',
                is_a($type, FloatPrimitive::class, true)   => 'float',
                is_a($type, BooleanPrimitive::class, true) => 'bool',
                default                                    => '?',
            };

            throw new NotNormalizableValueException(
                $exception->getMessage(),
                expectedTypes: [$expectedType],
                path: $context['deserialization_path'],
                useMessageForUser: true,
            );
        }
    }

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \in_array(Primitive::class, class_implements($type) ?: []);
    }

    public function getSupportedTypes(?string $format): array
    {
        return ['object' => true]; // Support objects, cache 'supportsDenormalization'
    }
}