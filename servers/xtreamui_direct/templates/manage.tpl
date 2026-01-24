<h2>Edit Login Information</h2>

<hr>

{if isset($error) && $error != null}
<div class="alert alert-danger">
    <p>{$error}</p>
</div>
{/if}


<div class="row">
    <form method="post" action="clientarea.php?action=productdetails">
      <input type="hidden" name="id" value="{$serviceid}" />
      <input type="hidden" name="customAction" value="edit" />
      {if isset($moduleParams.customfields['MAG Address'])}
      <div class="form-group">
        <label>Edit MAG</label>
        <input type="text" class="form-control" name="mac" value="{$moduleParams.customfields['MAG Address']|htmlentities}"/>
      </div>
      {else}
      <div class="form-group">
        <label>Username</label>
        <input type="text" class="form-control" name="username" value="{$moduleParams.username|htmlentities}"/>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" name="password" value="{$moduleParams.password|htmlentities}"/>
      </div>
      {/if}
      <button type="submit" class="btn btn-primary">Save</button>
    </form>
    <!-- <div class="col-sm-5">
        {$LANG.orderproduct}
    </div>
    <div class="col-sm-7">
        {$groupname} - {$product}
    </div> -->
</div>
<hr>

<div class="row">
    <div class="col-sm-4">
        <form method="post" action="clientarea.php?action=productdetails">
            <input type="hidden" name="id" value="{$serviceid}" />
            <button type="submit" class="btn btn-default btn-block">
                <i class="fa fa-arrow-circle-left"></i>
                Back to Overview
            </button>
        </form>
    </div>
</div>
