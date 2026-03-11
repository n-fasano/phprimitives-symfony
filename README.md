## PHPrimitives - Symfony

Symfony Serializer integration for [PHPrimitives](https://github.com/n-fasano/phprimitives).

### Installation

```bash
composer require fasano/phprimitives-symfony
```

### Setup

Register the denormalizer as a tagged service in `services.yaml`:

```yaml
Fasano\PHPrimitives\Symfony\PrimitiveDenormalizer:
    tags:
        - { name: serializer.normalizer }
```

### Usage

Any class implementing `Primitive` will be automatically denormalized via its `construct()` method. Primitive properties are denormalized directly from their scalar backing values.

```php
use Symfony\Component\Serializer\SerializerInterface;

final readonly class UserDto
{
    public function __construct(
        public Email $email,
        public Age $age,
    ) {}
}

$user = $serializer->denormalize([
    'email' => 'john.doe@example.com',
    'age' => 21,
], UserDto::class);
```

## Normalization

Normalization (serializing primitives back to scalars) is handled out of the box by PHPrimitives' built-in `JsonSerializable` support, no additional normalizer needed.