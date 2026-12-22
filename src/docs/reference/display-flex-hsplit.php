<div class="mg15">

    <h3 id="display-flex-hsplit">display-flex-hsplit</h3>

    <table>
    <tbody>
    <tr><th>hsplit</th><td><pre>
@include flex-row
@include flex-nowrap
& > * { flex: none }
</pre></td></tr>
    <tr><th>vsplit</th><td><pre>
@include flex-col
@include flex-nowrap
& > * { flex: none }
</pre></td></tr>
    <tr><th>hsplit-uniform</th><td><pre>
@include hsplit
& > * { flex: 1 1 0; min-width: 0; min-height: 0 }
&:has(> .fluid) > * { flex: none }
&:has(> .fluid) > .fluid { flex: 1 1 0; min-width: 0; min-height: 0 }
</pre></td></tr>
    <tr><th>vsplit-uniform</th><td><pre>
@include vsplit
& > * { flex: 1 1 0; min-width: 0; min-height: 0 }
&:has(> .fluid) > * { flex: none }
&:has(> .fluid) > .fluid { flex: 1 1 0; min-width: 0; min-height: 0 }
</pre></td></tr>
    <tr><th>shrink</th><td><code>@include flex-shrink</code></td></tr>
    <tr><th>grow</th><td><code>@include flex-grow</code></td></tr>
    <tr><th>fluid</th><td><code>@include flex-fluid</code></td></tr>
    </tbody>
    </table>

</div>
