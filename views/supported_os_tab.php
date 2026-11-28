<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/supported_os/supported_os" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/supported_os/supported_os" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>

<h2><i class="fa fa-apple"></i> Supported OS <button type="button" id="supported-os-recheck" data-i18n="supported_os.recheck" class="btn btn-default btn-xs"></button></h2>

<div id="supported_os-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
    <div id="supported_os-view" class="row hide">
        <div class="col-md-3">
            <table class="table table-striped">
                <tr>
                    <th data-i18n="supported_os.current_os"></th>
                    <td id="supported_os-current_os"></td>
                </tr>
                <tr>
                    <th data-i18n="supported_os.highest_supported"></th>
                    <td id="supported_os-highest_supported"></td>
                </tr>
                <tr>
                    <th data-i18n="supported_os.shipping_os"></th>
                    <td id="supported_os-shipping_os"></td>
                </tr>
                <tr>
                    <th data-i18n="supported_os.machine_id"></th>
                    <td id="supported_os-machine_id"></td>
                </tr>
                <tr>
                    <th data-i18n="supported_os.last_touch"></th>
                    <td id="supported_os-last_touch"></td>
                </tr>
            </table>
        </div>
    </div>

<script>
$(document).on('appReady', function(e, lang) {
    $('#supported-os-recheck').on('click', function(e) {
        e.preventDefault();
        var $btn = $(this);
        if ($btn.prop('disabled')) {
            return;
        }
        $btn.prop('disabled', true);
        $.post(appUrl + '/module/supported_os/recheck_highest_os/' + serialNumber)
            .done(function() {
                window.location.reload();
            })
            .fail(function() {
                $btn.prop('disabled', false);
            });
    });

    window.getSupportedOsDetailData = window.getSupportedOsDetailData || function() {
        if (window.mrSupportedOsData) {
            return $.Deferred().resolve(window.mrSupportedOsData).promise();
        }

        if (!window.mrSupportedOsPromise) {
            window.mrSupportedOsPromise = $.getJSON(appUrl + '/module/supported_os/get_data/' + serialNumber)
                .done(function(data) {
                    window.mrSupportedOsData = data;
                })
                .fail(function() {
                    window.mrSupportedOsPromise = null;
                });
        }

        return window.mrSupportedOsPromise;
    };

    // Format version: round to whole number if major version > 10
    // e.g., 10.13.6 stays 10.13.6, but 26.0.0 becomes 26
    function formatSupportedOSVersion(version) {
        var versionStr = mr.integerToVersion(version);
        var parts = versionStr.split('.');
        var majorVersion = parseInt(parts[0], 10);
        
        if (majorVersion > 10 && parts.length > 0) {
            // Round to whole number for versions > 10
            return majorVersion.toString();
        }
        return versionStr;
    }

    // Get supported_os data
    window.getSupportedOsDetailData().done(function( data ) {
        // Check if we have valid data
        var highest = data.highest_supported;
        var highestMissing = (highest == null || highest === '' || highest === 0 || highest === '0');
        if( ! data.current_os || highestMissing){
            $('#supported_os-msg').text(i18n.t('no_data'));
            $('#supported_os-cnt').empty().hide()
                .removeClass('alert-success alert-warning alert-danger alert-info')
                .removeAttr('data-mr-badge-pending')
                .attr('data-mr-badge-from-tab', '1');
        } else {

            // Hide
            $('#supported_os-msg').text('');
            $('#supported_os-view').removeClass('hide');

            // Format current_os with status indicator if not up to date
            // current_os should not be rounded, use full version
            var currentOsVersion = mr.integerToVersion(data.current_os);
            var isUpToDate = data.highest_supported <= data.current_os;
            var sosBadgeClass = isUpToDate ? 'alert-success' : 'alert-warning';
            var sosLabel = formatSupportedOSVersion(data.highest_supported);
            if (!sosLabel || sosLabel === '0' || sosLabel === '0.0.0') {
                $('#supported_os-cnt').empty().hide()
                    .removeClass('alert-success alert-warning alert-danger alert-info')
                    .removeAttr('data-mr-badge-pending')
                    .attr('data-mr-badge-from-tab', '1');
            } else {
                $('#supported_os-cnt')
                    .text(sosLabel)
                    .removeClass('alert-success alert-warning alert-danger alert-info')
                    .addClass(sosBadgeClass)
                    .css('display', '')
                    .removeAttr('data-mr-badge-pending')
                    .attr('data-mr-badge-from-tab', '1');
            }
            
            if (isUpToDate) {
                $('#supported_os-current_os').text(currentOsVersion);
            } else {
                // Show warning label when not up to date
                var statusLabel = mr.label(currentOsVersion, 'warning');
                $('#supported_os-current_os').html(statusLabel);
            }
                
            // shipping_os should not be rounded, use full version
            $('#supported_os-shipping_os').text(mr.integerToVersion(data.shipping_os));
            // Only highest_supported should be rounded
            $('#supported_os-highest_supported').text(formatSupportedOSVersion(data.highest_supported));
            $('#supported_os-machine_id').text(data.machine_id);

            // Format and fill date
            var colvar = data.last_touch;
            if(colvar > 0){
                var date = new Date(colvar * 1000);
                $('#supported_os-last_touch').html('<span title="'+moment(date).format('llll')+'">'+moment(date).fromNow()+'</span>');
            } else {
                $('#supported_os-last_touch').text(i18n.t('supported_os.never'));
            }
        }
    }).fail(function() {
        $('#supported_os-msg').text(i18n.t('error.loading'));
        // Fail ≠ unknown OS: show ? so transient errors don't wipe a good prefetch.
        $('#supported_os-cnt')
            .text('?')
            .removeClass('alert-success alert-warning alert-danger alert-info')
            .addClass('alert-warning')
            .removeAttr('data-mr-badge-pending data-mr-badge-from-tab')
            
            .css('display', '');
    });
});

</script>