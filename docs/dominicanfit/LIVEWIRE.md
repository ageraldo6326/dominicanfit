# DominicanFit · Contrato de interacción con Livewire

**SDD 1.1** · Complemento de [SDD.md](SDD.md) y [PLAN.md](PLAN.md).

## Regla para Codex

En la aplicación Laravel, toda interacción del MVP se implementa con Livewire, vistas Blade y estilos Tailwind. El HTML local solo sirve para comparar la experiencia visual. No copiar su lógica de simulación a Laravel. El programa de extracción de recursos se ejecuta una vez durante el desarrollo y no se distribuye como parte de la interfaz.

Comprobar primero la versión de Livewire que resuelve Composer. Los ejemplos siguen la sintaxis de Livewire 3 y 4. Mantener las convenciones de archivos de la versión instalada.

## Ejemplo de formulario

Fragmento Blade de la variante por peso. El componente debe aportar las propiedades, el cálculo y la acción de guardado. No es una implementación completa.

```blade
<form wire:submit="save">
    <label for="weight">Peso corporal</label>
    <input id="weight" type="text" inputmode="decimal"
           wire:model.live.debounce.400ms="weight">
    @error('weight') <p role="alert">{{ $message }}</p> @enderror

    <label for="weightUnit">Unidad</label>
    <select id="weightUnit" wire:model.live="weightUnit">
        <option value="lb">Libras (lb)</option>
        <option value="kg">Kilogramos (kg)</option>
    </select>

    <output aria-live="polite">
        {{ $preview === null ? '—' : number_format($preview, 1, '.', '') . '%' }}
    </output>
    <button type="submit" wire:loading.attr="disabled" wire:target="save">
        Guardar medición
    </button>
</form>
```

Inicializar la unidad desde la ficha con respaldo en lb. La propiedad de vista previa es informativa. Al guardar, validar fecha y peso, resolver el perfil del usuario autenticado y recalcular el resultado con el servicio PHP antes de persistir. Normalizar la coma decimal sin perder los estados intermedios de escritura.

## Flujo entre componentes

1. Al pulsar «Nueva medición», conservar fecha y método. Abrir la ficha si se requiere.
2. Al guardar la ficha, actualizar el avatar y devolver el control a la medición pendiente. Si se cancela, no registrar nada.
3. Al guardar o eliminar una medición, actualizar las consultas del usuario autenticado después de completar la escritura. Mantener el mes y los filtros pertinentes. Conservar la selección anterior si sigue siendo válida.
4. Si los componentes son independientes, usar eventos de Livewire como `profile-saved` y `measurement-changed`. Si comparten un padre, puede bastar con actualizar su estado. Evitar refrescos duplicados y eventos que transporten datos personales innecesarios.
5. Usar controles de teclado, `wire:keydown.escape` cuando corresponda, mensajes de validación y estados de carga. Comprobar la gestión del foco en navegador.

## Matriz de pruebas pendientes

| ID | Nivel | Resultado esperado |
|---|---|---|
| LW-01 | Componente | La ficha nueva muestra lb, pies y pulgadas. Guarda solo con nombre y restaura la selección del avatar al volver a abrirla. |
| LW-02 | Componente | Al escribir 180 lb con el perfil C02, se obtiene 25.0 %. El servicio de guardado recalcula el resultado aunque se altere la vista previa. |
| LW-03 | Componente | Una ficha incompleta abre el editor y vuelve al formulario con la fecha y método elegidos. El método gimnasio sigue disponible. |
| LW-04 | Componente y MySQL | Dos métodos distintos en una fecha son válidos. Un duplicado muestra error y no sobrescribe la fila original. |
| LW-05 | Autorización | La cuenta B no puede abrir, editar ni borrar registros de A aunque invoque directamente una acción con un identificador ajeno. |
| LW-06 | Navegador | Tras guardar, editar o eliminar se actualizan el indicador, la curva, el calendario y la lista sin recarga completa. |
| LW-07 | Navegador | Los filtros preservan el método. El cambio de mes funciona, Escape cierra el diálogo y el foco vuelve al control que lo abrió. |
| LW-08 | Navegador | Una entrada inválida no conserva un porcentaje anterior como si siguiera vigente. El botón de guardar impide envíos dobles. |

Usar `Livewire::actingAs($user)` y `Livewire::test(...)` con `set`, `call`, `assertHasErrors` y aserciones de base de datos según corresponda. Las pruebas de componentes no cubren por sí solas el foco, los clics y el diseño móvil. Ejecutar también la revisión de navegador del plan.

[Enlace de campos](https://livewire.laravel.com/docs/4.x/wire-model) · [Pruebas de componentes](https://livewire.laravel.com/docs/4.x/testing)
