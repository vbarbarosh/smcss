<div class="mg15">

    <h3 id="text-ellipsis">text-ellipsis</h3>

    <table>
    <tbody>
    <tr><th>ellipsis</th><td class="app-ff-roboto">One line; the rest is cut with an ellipsis.</td></tr>
    <tr><th>ellipsis2</th><td class="app-ff-roboto">At most two lines. A line ends between words; only a word longer than the line, such as a link, is broken.</td></tr>
    <tr><th>ellipsis3</th><td class="app-ff-roboto">The same with three lines.</td></tr>
    </tbody>
    </table>

    <div class="flex-row flex-wrap gap15">
        <div class="mg5">
            <p><code>ellipsis</code></p>
            <div class="w200 p10 dashed">
                <div class="ellipsis">Responsive banners for every campaign of the season, in every language of the world</div>
            </div>
        </div>
        <div class="mg5">
            <p><code>ellipsis2</code> words stay whole</p>
            <div class="w200 p10 dashed">
                <div class="ellipsis2">Responsive banners for every campaign of the season, in every language of the world</div>
            </div>
        </div>
        <div class="mg5">
            <p><code>ellipsis2</code> a long link breaks</p>
            <div class="w200 p10 dashed">
                <div class="ellipsis2">https://example.com/campaign/of/the/season/in/every/language/of/the/world</div>
            </div>
        </div>
        <div class="mg5">
            <p><code>ellipsis3</code></p>
            <div class="w200 p10 dashed">
                <div class="ellipsis3">Responsive banners for every campaign of the season, in every language of the world</div>
            </div>
        </div>
    </div>

    <p>Keep <code>padding-bottom</code> off <code>ellipsis2</code> and <code>ellipsis3</code>: the next line shows in it. Put the padding on a box around them, as above.</p>

    <div class="flex-row">
        <div class="mg5">
            <p><code>p20 ellipsis2</code> a third line shows</p>
            <div class="w200 p20 dashed ellipsis2">
                <span class="db green">Responsive banners for every campaign of the season, in every language of the world</span>
            </div>
        </div>
    </div>

</div>
