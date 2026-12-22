<div class="mg15">

    <h3 id="display-flex">display-flex</h3>

    <table>
    <tbody>
    <tr><th>flex-row</th><td><code>display: flex<br>flex-direction: row</code></td></tr>
    <tr><th>iflex-row</th><td><code>display: inline-flex<br>flex-direction: row</code></td></tr>
    <tr><th>flex-row-wrap</th><td><code>@include flex-row<br>@include flex-wrap</code></td></tr>
    <tr><th>flex-row-c</th><td></td></tr>
    <tr><th>flex-row-cl</th><td></td></tr>
    <tr><th>flex-row-cr</th><td></td></tr>
    <tr><th>flex-row-ct</th><td></td></tr>
    <tr><th>flex-row-cb</th><td></td></tr>
    <tr><th>flex-row-tl</th><td></td></tr>
    <tr><th>flex-row-tr</th><td></td></tr>
    <tr><th>flex-row-bl</th><td></td></tr>
    <tr><th>flex-row-br</th><td></td></tr>
    <tr><th>flex-row-uniform</th><td><code>@include flex-row<br>&amp; > * { flex: 1; min-width: 0 }</code></td></tr>
    <tr><th>iflex-row-c</th><td><code>@include iflex-row<br>@include flex-center</code></td></tr>
    <tr><th>flex-col</th><td><code>display: flex<br>flex-direction: column</code></td></tr>
    <tr><th>iflex-col</th><td><code>display: inline-flex<br>flex-direction: column</code></td></tr>
    <tr><th>flex-col-c</th><td></td></tr>
    <tr><th>flex-col-cl</th><td></td></tr>
    <tr><th>flex-col-cr</th><td></td></tr>
    <tr><th>flex-col-ct</th><td></td></tr>
    <tr><th>flex-col-cb</th><td></td></tr>
    <tr><th>flex-col-tl</th><td></td></tr>
    <tr><th>flex-col-tr</th><td></td></tr>
    <tr><th>flex-col-bl</th><td></td></tr>
    <tr><th>flex-col-br</th><td></td></tr>
    <tr><th>flex-col-uniform</th><td><code>@include flex-col<br>&amp; > * { flex: 1; min-height: 0 }</code></td></tr>
    <tr><th>iflex-col-c</th><td><code>@include iflex-col<br>@include flex-center</code></td></tr>
    <tr><th>flex-wrap</th><td></td></tr>
    <tr><th>flex-nowrap</th><td></td></tr>
    <tr><th>flex-wrap-rev</th><td></td></tr>
    <tr><th>flex-center</th><td></td></tr>
    <tr><th>flex-align-start</th><td><code>align-items: flex-start</code></td></tr>
    <tr><th>flex-align-end</th><td><code>align-items: flex-end</code></td></tr>
    <tr><th>flex-align-center</th><td><code>align-items: center</code></td></tr>
    <tr><th>flex-align-baseline</th><td><code>align-items: baseline</code></td></tr>
    <tr><th>flex-align-stretch</th><td><code>align-items: stretch</code></td></tr>
    <tr><th>flex-self-start</th><td><code>align-self: flex-start</code></td></tr>
    <tr><th>flex-self-end</th><td><code>align-self: flex-end</code></td></tr>
    <tr><th>flex-self-center</th><td><code>align-self: center</code></td></tr>
    <tr><th>flex-self-baseline</th><td><code>align-self: baseline</code></td></tr>
    <tr><th>flex-self-stretch</th><td><code>align-self: stretch</code></td></tr>
    <tr><th>flex-justify-start</th><td><code>justify-content: flex-start</code></td></tr>
    <tr><th>flex-justify-end</th><td><code>justify-content: flex-end</code></td></tr>
    <tr><th>flex-justify-center</th><td><code>justify-content: center</code></td></tr>
    <tr><th>flex-justify-between</th><td><code>justify-content: space-between</code></td></tr>
    <tr><th>flex-justify-around</th><td><code>justify-content: space-around</code></td></tr>
    <tr><th>flex-grow</th><td><code>flex-grow: 1</code></td></tr>
    <tr><th>flex-nogrow</th><td><code>flex-grow: 0</code></td></tr>
    <tr><th>flex-shrink</th><td><pre>
flex-shrink: 1
flex-basis: auto
min-width: 0
min-height: 0
</pre></td></tr>
    <tr><th>flex-fluid</th><td><pre>
@include flex-grow
@include flex-shrink
// Fix for IE10 and IE11; *flex-basis: auto* doesn't work
-ms-flex-preferred-size: 0
</pre></td></tr>
    <tr><th>flex-static</th><td><code>@include flex-nogrow<br>@include flex-noshrink</code></td></tr>
    </tbody>
    </table>

</div>
