<div class="mg15">

    <h3 id="expand">expand</h3>

    <table>
    <tbody>
    <tr><th>expand-<span class="n">A</span>-<span class="n">B</span></th><td><pre>
display: block     // Very often target of this class will be A element
position: relative // Almost always children will be absolutely positioned
&:before { display: block; content: ''; padding-top: <span class="n">B</span> / <span class="n">A</span> * 100% }
</pre></td></tr>
    </tbody>
    </table>

</div>
