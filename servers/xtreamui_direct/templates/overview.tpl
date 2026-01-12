<link href="modules/servers/xtreamui_direct/templates/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

<h3>Credentials</h3>


<ul class="list-group">
  {if isset($moduleParams.customfields['MAG Address']) }
  <li class="list-group-item"><b>MAC:</b> {$moduleParams.customfields['MAG Address']|htmlentities}</li>
  <li class="list-group-item"><b>URL:</b> {$moduleParams.configoption4|htmlentities}c</li>

  {if isset($moduleParams.configoption13) && $moduleParams.configoption13 == "MPEGTV"}
  <li class="list-group-item"><b>Username:</b> {$moduleParams.username|htmlentities}</li>
  <li class="list-group-item"><b>Password:</b> {$moduleParams.password|htmlentities}</li>
  <li class="list-group-item"><b>EPG:</b> {$moduleParams.configoption4|htmlentities}xmltv.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}</li>
  {/if}

  {else}

  <li class="list-group-item"><b>Username:</b> {$moduleParams.username|htmlentities}</li>
  <li class="list-group-item"><b>Password:</b> {$moduleParams.password|htmlentities}</li>
  <li class="list-group-item"><b>EPG:</b> {$moduleParams.configoption4|htmlentities}xmltv.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}</li>


<b>Select your line type:</b>
<select id="mySelect" class="form-control select-inline">
<option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=m3u_plus&output=ts">M3U-MPEGTS</option>
  <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=gigablue&output=ts">GigaBlue-MPEGTS</option>
  <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=enigma16&output=ts">Enigma.2.OE.1.6-MPEGTS</option>
  <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=dreambox&output=ts">DreamBox.OE.2.0-MPEGTS</option>
  <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=simple&output=ts">Simple.List-MPEGTS</option>
  <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=octagon&output=ts">Octagon-MPEGTS</option>
  <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=starlivev3&output=ts">StarLive.v3/StarSat.HD6060.AZClass-MPEGTS</option>
  <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=mediastar&output=ts">MediaStar/StarLive/Geant/Tiger-MPEGTS</option>
  <option value="wget -O /etc/enigma2/iptv.sh &quot;{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=enigma216_script&output=ts&quot; && chmod 777 /etc/enigma2/iptv.sh && /etc/enigma2/iptv.sh">Enigma.2.OE.1.6.AutoScript-MPEGTS</option>
  <option value="wget -O /etc/enigma2/iptv.sh &quot;{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=enigma22_script&output=ts&quot; && chmod 777 /etc/enigma2/iptv.sh && /etc/enigma2/iptv.sh&quot; && chmod 777 /etc/enigma2/iptv.sh && /etc/enigma2/iptv.sh">Enigma.2.OE.2.0.AutoScript-MPEGTS</option>
  <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=starlivev5&output=ts">StarLive.v5-MPEGTS</option>
 <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=webtvlist&output=ts">WebTVList-MPEGTS</option>
  <option value="wget -qO /var/bin/iptv &quot;{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=octagon_script&output=ts&quot;">OctagonAutoscript-MPEGTS</option>
 <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=ariva&output=ts">Ariva-MPEGTS</option>
 <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=spark&output=ts">Spark-MPEGTS</option>
 <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=gst&output=ts">Geant/Starsat/Tiger/Qmax/Hyper/Royal(old)-MPEGTS</option>
<option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=fps&output=ts">Fortec99/Prifix9400/Starport-MPEGTS</option>
 <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=revosun&output=ts">Revolution6060|Sunplus-MPEGTS</option>
 <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=starsat7000&output=ts">Starsat.7000-MPEGTS</option>
 <option value="{$moduleParams.configoption4|htmlentities}get.php?username={$moduleParams.username|htmlentities}&password={$moduleParams.password|htmlentities}&type=zorro&output=ts">Zorro-MPEGTS</option>
</select>

<br/><br/>
<input id="url" class="form-control input-inline input-400" onclick="myFunction()" type="text" />
<script>
  $(document).ready(function() {
    $('#mySelect').change(function() {
      $('#url').val($('#mySelect').val());
    })
    $('#url').val($('#mySelect').val());
  })

  function myFunction() {
    /* Get the text field */
    var copyText = document.getElementById("url");

    /* Select the text field */
    copyText.select();
    copyText.setSelectionRange(0, 99999); /*For mobile devices*/

    /* Copy the text inside the text field */
    document.execCommand("copy");
  }
</script>
  <!-- <li class="list-group-item"><b>URL:</b> {$moduleParams.configoption4|htmlentities}</li> -->
  {/if}
</ul>


<!-- <p>Please Remember: When overriding the default product overview output, it is important to provide the product details and information that are normally displayed on this page. These are provided below.</p> -->
<!--
<div class="alert alert-info">
    Any variables you define inside the ClientArea module function can also be accessed and used here, for example: {$extraVariable1} &amp; {$extraVariable2}
</div> -->

<h3>{$LANG.clientareaproductdetails}</h3>

<hr>

<div class="row">
    <div class="col-sm-5">
        {$LANG.clientareahostingregdate}
    </div>
    <div class="col-sm-7">
        {$regdate}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.orderproduct}
    </div>
    <div class="col-sm-7">
        {$groupname} - {$product}
    </div>
</div>


{foreach from=$configurableoptions item=configoption}
    <div class="row">
        <div class="col-sm-5">
            {$configoption.optionname}
        </div>
        <div class="col-sm-7">
            {if $configoption.optiontype eq 3}
                {if $configoption.selectedqty}
                    {$LANG.yes}
                {else}
                    {$LANG.no}
                {/if}
            {elseif $configoption.optiontype eq 4}
                {$configoption.selectedqty} x {$configoption.selectedoption}
            {else}
                {$configoption.selectedoption}
            {/if}
        </div>
    </div>
{/foreach}
<!--
{foreach from=$productcustomfields item=customfield}
    <div class="row">
        <div class="col-sm-5">
            {$customfield.name}
        </div>
        <div class="col-sm-7">
            {$customfield.value}
        </div>
    </div>
{/foreach} -->


<div class="row">
    <div class="col-sm-5">
        {$LANG.orderpaymentmethod}
    </div>
    <div class="col-sm-7">
        {$paymentmethod}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.firstpaymentamount}
    </div>
    <div class="col-sm-7">
        {$firstpaymentamount}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.recurringamount}
    </div>
    <div class="col-sm-7">
        {$recurringamount}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.clientareahostingnextduedate}
    </div>
    <div class="col-sm-7">
        {$nextduedate}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.orderbillingcycle}
    </div>
    <div class="col-sm-7">
        {$billingcycle}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.clientareastatus}
    </div>
    <div class="col-sm-7">
        {$status}
    </div>
</div>

{if $suspendreason}
    <div class="row">
        <div class="col-sm-5">
            {$LANG.suspendreason}
        </div>
        <div class="col-sm-7">
            {$suspendreason}
        </div>
    </div>
{/if}

<hr>

<div class="row">
    {if (!isset($moduleParams.customfields['MAG Address']) && $enablePlayer == "on") || ($moduleParams.configoption13 == "MPEGTV" && $enablePlayer == "on")}
    <div class="col-sm-4">
        <form method="post" action="clientarea.php?action=productdetails">
            <input type="hidden" name="id" value="{$serviceid}" />
            <input type="hidden" name="customAction" value="watch" />
            <button type="submit" class="btn btn-primary btn-block btn-lg">
                <i class="fas fa-tv"></i> Watch
            </button>
        </form>
    </div>
    {/if}

    <!-- <div class="col-sm-4">
      <form method="post" action="clientarea.php?action=productdetails">
        <input type="hidden" name="id" value="{$serviceid}" />
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="a" value="watch" />

        <button type="submit" class="btn btn-primary btn-block btn-lg">
            <i class="fas fa-tv"></i> Watch
        </button>
      </form>
    </div> -->

    {if $allowEdit == "on"}
    <div class="col-sm-4">
        <form method="post" action="clientarea.php?action=productdetails">
            <input type="hidden" name="id" value="{$serviceid}" />
            <input type="hidden" name="customAction" value="manage" />
            <!-- <input type="hidden" name="a" value="actionOneFunction"/> -->
            <button type="submit" class="btn btn-primary btn-block btn-lg">
                <i class="fas fa-pencil-alt"></i> Edit Login Information
            </button>
        </form>
    </div>
    {/if}


<!--
    {if $packagesupgrade}
        <div class="col-sm-4">
            <a href="upgrade.php?type=package&amp;id={$id}" class="btn btn-success btn-block">
                {$LANG.upgrade}
            </a>
        </div>
    {/if} -->

    <div class="col-sm-4">
        <a href="clientarea.php?action=cancel&amp;id={$id}" class="btn btn-danger btn-lg btn-block{if $pendingcancellation}disabled{/if}">
          <i class="fas fa-times"></i>
            {if $pendingcancellation}
                {$LANG.cancellationrequested}
            {else}
                {$LANG.cancel}
            {/if}
        </a>
    </div>
</div>
