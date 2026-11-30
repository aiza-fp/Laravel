<html>
    <body>
        <ul>
        @forelse ($productos as $producto)
            <li>{{ $producto->nombre }} - ${{ $producto->precio }}</li>
        @empty
            <p>Ez dago produkturik erakusteko.</p>
        @endforelse
        </ul>
    </body>
</html>
