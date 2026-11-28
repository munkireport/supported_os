<?php $this->view('partials/head'); ?>

<div class="container">
    <div class="row"><span id="supported_os_pull_all"></span></div>
    <div class="col-lg-5">
        <div id="GetAllSupportedOS-Progress" class="progress hide">
            <div class="progress-bar progress-bar-success progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>
            <div class="progress-bar-label"><span id="Progress-Bar-Percent"></span></div>
        </div>
        <br id="Progress-Space" class="hide">
        <div id="SupportedOS-Status"></div>
        <div id="SupportedOS-Match-Errors"></div>
    </div>
</div>  <!-- /container -->

<script>
var supported_os_pull_all_running = 0;

$(document).on('appReady', function(e, lang) {

    // Get JSON of admin data
    $.getJSON(appUrl + '/module/supported_os/get_admin_data', function (processdata) {

        // Build table
        var sosrows = '<table class="table table-striped table-condensed" id="supported_os_status"><tbody>'

        if (processdata['last_update'] > 0){
            var date = new Date(processdata['last_update'] * 1000);
            sosrows = sosrows + '<tr><th>'+i18n.t('supported_os.last_cache_update')+'</th><td id="sos_time"><span title="'+moment(date).fromNow()+'">'+moment(date).format('llll')+'</span></td></tr>';
        } else {
            sosrows = sosrows + '<tr><th>'+i18n.t('supported_os.last_cache_update')+'</th><td id="sos_time">'+i18n.t('supported_os.never')+'</td></tr>';
        }

        if (processdata['source'] == 1){
            sosrows = sosrows + '<tr><th>'+i18n.t('supported_os.cache_source')+'</th><td id="sos_source"><a href="https://github.com/munkireport/supported_os/blob/master/supported_os_data.yml" target="_blank">'+i18n.t('supported_os.github')+'</a></td></tr>';
        } else if (processdata['source'] == 2){
            sosrows = sosrows + '<tr><th>'+i18n.t('supported_os.cache_source')+'</th><td id="sos_source">'+i18n.t('supported_os.local')+'</td></tr>';
        }

        sosrows = sosrows + '<tr><th>'+i18n.t('supported_os.current_os')+'</th><td id="sos_current_os">'+(mr.integerToVersion(processdata['current_os']))+'</td></tr>';

        $('#SupportedOS-Status').html(sosrows+'</tbody></table>') // Close table framework and assign to HTML ID
    });

    // Generate pull all button and header    
    $('#supported_os_pull_all').html('<h3 class="col-lg-6" >&nbsp;&nbsp;<i class="fa fa-apple"></i> '+i18n.t('supported_os.title_admin')+'&nbsp;&nbsp;<button id="GetAllSupportedOS" class="btn btn-default btn-xs">'+i18n.t("supported_os.pull_in_all")+'</button>&nbsp;&nbsp;<button id="UpdateSupportedOS" class="btn btn-default btn-xs">'+i18n.t("supported_os.update_cache_file")+'</button>&nbsp;<i id="GetAllSupportedOSProgess" class="hide fa fa-cog fa-spin" aria-hidden="true"></i></h3>');
    
    // Update cache file function
    $('#UpdateSupportedOS').click(function (e) {
        // Disable buttons
        $('#GetAllSupportedOS').addClass('disabled');
        $('#GetAllSupportedOSProgess').removeClass('hide');
        $('#UpdateSupportedOS').addClass('disabled');

        $.post(appUrl + '/module/supported_os/update_cached_data', {}, function (processdata) {
            if(processdata['status'] == 1){
                var date = new Date(processdata['timestamp'] * 1000);
                $('#sos_time').html('<span title="'+moment(date).fromNow()+'">'+moment(date).format('llll')+'</span>')
                $('#sos_source').html('<a href="https://github.com/munkireport/supported_os/blob/master/supported_os_data.yml" target="_blank">'+i18n.t('supported_os.update_from_github')+'</a>')
                $('#sos_current_os').html(mr.integerToVersion(processdata['current_os']))
                $('#GetAllSupportedOS').removeClass('disabled');
                $('#UpdateSupportedOS').removeClass('disabled');
                $('#GetAllSupportedOSProgess').addClass('hide');

            } else if(processdata['status'] == 2){

                var date = new Date(processdata['timestamp'] * 1000);
                $('#sos_time').html('<span title="'+moment(date).fromNow()+'">'+moment(date).format('llll')+'</span>')
                $('#sos_source').html(i18n.t('supported_os.update_from_local'))
                $('#sos_current_os').html(mr.integerToVersion(processdata['current_os']))
                $('#GetAllSupportedOS').removeClass('disabled');
                $('#UpdateSupportedOS').removeClass('disabled');
                $('#GetAllSupportedOSProgess').addClass('hide');
            }
        }, 'json');
    });

    supported_os_pull_all_running = 0;

    // Process all serials
    $('#GetAllSupportedOS').click(function (e) {
        $('#GetAllSupportedOS').html(i18n.t('supported_os.processing')+'...');
        $('#Progress-Bar-Percent').text('0%');
        $('#GetAllSupportedOS-Progress').removeClass('hide');
        $('#Progress-Space').removeClass('hide');
        $('#GetAllSupportedOS').addClass('disabled');
        $('#UpdateSupportedOS').addClass('disabled');
        $('#SupportedOS-Match-Errors').empty();
        supported_os_pull_all_running = 1;

        $.getJSON(appUrl + '/module/supported_os/pull_all_supported_os_data', function (processdata) {
            if (!processdata || !processdata.length) {
                finishSupportedOsPullAll();
                return;
            }
            process_supported_os_chunks(processdata, 0, 0);
        }).fail(function () {
            finishSupportedOsPullAll();
        });
    });
});

function finishSupportedOsPullAll() {
    $('#GetAllSupportedOS').html(i18n.t('supported_os.pull_in_all'));
    $('#GetAllSupportedOS').removeClass('disabled');
    $('#UpdateSupportedOS').removeClass('disabled');
    supported_os_pull_all_running = 0;
    $("#Progress-Space").fadeOut(1200, function() {
        $('#Progress-Space').addClass('hide');
        var progresselement = document.getElementById('Progress-Space');
        if (progresselement) {
            progresselement.style.display = null;
            progresselement.style.opacity = null;
        }
    });
    $("#GetAllSupportedOS-Progress").fadeOut(1200, function() {
        $('#GetAllSupportedOS-Progress').addClass('hide');
        var progresselement = document.getElementById('GetAllSupportedOS-Progress');
        if (progresselement) {
            progresselement.style.display = null;
            progresselement.style.opacity = null;
        }
        $('.progress-bar').css('width', 0+'%').attr('aria-valuenow', 0);
    });
}

function appendSupportedOsMatchError(status, serial) {
    var line = document.createElement('div');
    line.textContent = (status || 'Error') + ' -- ' + (serial || '');
    $('#SupportedOS-Match-Errors').append(line);
}

function updateSupportedOsPullProgress(progressvalue, progressmax) {
    var processpercent = progressmax ? Math.round((progressvalue / progressmax) * 100) : 100;
    $('.progress-bar').css('width', (processpercent+'%')).attr('aria-valuenow', processpercent).attr('aria-valuemax', progressmax);
    $('#Progress-Bar-Percent').text(progressvalue+"/"+progressmax);
}

function process_supported_os_chunks(processdata, start, progressvalue) {
    var chunkSize = 50;
    var progressmax = processdata.length;
    var chunk = processdata.slice(start, start + chunkSize);

    if (!chunk.length) {
        finishSupportedOsPullAll();
        return;
    }

    $.ajax({
        url: appUrl + '/module/supported_os/pull_all_supported_os_data',
        type: 'POST',
        dataType: 'json',
        data: { serials: JSON.stringify(chunk) },
        timeout: 120000,
        success: function (result) {
            if (!result || !result.status || !result.results || !result.results.length) {
                var msg = (result && result.error) ? result.error : 'Chunk failed';
                for (var i = 0; i < chunk.length; i++) {
                    appendSupportedOsMatchError(msg, chunk[i]);
                }
                progressvalue += chunk.length;
                updateSupportedOsPullProgress(progressvalue, progressmax);
                if (progressvalue >= progressmax) {
                    finishSupportedOsPullAll();
                    return;
                }
                setTimeout(function() {
                    process_supported_os_chunks(processdata, start + chunkSize, progressvalue);
                }, 0);
                return;
            }
            var items = result.results;
            for (var i = 0; i < items.length; i++) {
                var status = items[i].process_status || '';
                if (status !== 'Machine processed') {
                    appendSupportedOsMatchError(status, items[i].serial);
                }
            }
            progressvalue += chunk.length;
            updateSupportedOsPullProgress(progressvalue, progressmax);
            if (progressvalue >= progressmax) {
                finishSupportedOsPullAll();
                return;
            }
            setTimeout(function() {
                process_supported_os_chunks(processdata, start + chunkSize, progressvalue);
            }, 0);
        },
        error: function(xhr, textStatus, errorThrown) {
            var msg = textStatus === 'timeout' ? 'Request timeout' : (errorThrown || textStatus);
            for (var i = 0; i < chunk.length; i++) {
                appendSupportedOsMatchError(msg, chunk[i]);
            }
            progressvalue += chunk.length;
            updateSupportedOsPullProgress(progressvalue, progressmax);
            if (progressvalue >= progressmax) {
                finishSupportedOsPullAll();
                return;
            }
            setTimeout(function() {
                process_supported_os_chunks(processdata, start + chunkSize, progressvalue);
            }, 0);
        }
    });
}

// Warning about leaving page if supported os pull all is running
window.onbeforeunload = function() {
    if (supported_os_pull_all_running == 1) {
        return i18n.t('supported_os.leave_page_warning');
    } else {
        return;
    }
};

</script>

<?php $this->view('partials/foot'); ?>
