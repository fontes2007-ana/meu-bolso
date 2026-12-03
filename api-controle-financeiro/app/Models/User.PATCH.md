# Ajuste no model User (app/Models/User.php)

Adicione os relacionamentos abaixo (e confirme que a classe usa o trait HasApiTokens):

```php
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // ...

    public function categorias(): HasMany
    {
        return $this->hasMany(Categoria::class);
    }

    public function lancamentos(): HasMany
    {
        return $this->hasMany(Lancamento::class);
    }
}
```
