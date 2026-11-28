// Custom formatters for Supported OS listing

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

// Formatter for highest_supported column - rounds to whole number if > 10
var formatSupportedOSHighestSupported = function(col, row) {
    var cell = $('td:eq('+col+')', row),
        value = cell.text().trim();
    
    if (value && value.indexOf(".") == -1) {
        // Convert integer to version first
        value = mr.integerToVersion(value);
    }
    
    // Apply rounding if > 10
    var formatted = formatSupportedOSVersion(value);
    cell.text(formatted);
}

// Formatter for current_os column - shows warning label if not up to date
var formatSupportedOSCurrentOS = function(col, row) {
    var cell = $('td:eq('+col+')', row),
        currentOs = cell.text().trim();
    
    // Convert to version if needed
    if (currentOs && currentOs.indexOf(".") == -1) {
        currentOs = mr.integerToVersion(currentOs);
    }
    
    // Get highest_supported raw value from the same row (column 4, current_os is column 3)
    // Since formatters run in order, this cell still contains raw data
    var highestSupportedCell = $('td:eq(4)', row);
    var highestSupported = highestSupportedCell.text().trim();
    
    // Convert to version for comparison if needed
    if (highestSupported && highestSupported.indexOf(".") == -1) {
        highestSupported = mr.integerToVersion(highestSupported);
    }
    
    // Compare versions (convert to integers for comparison)
    // Remove dots and pad to 6 digits for comparison
    var currentOsInt = parseInt((currentOs || '').replace(/\./g, '').padEnd(6, '0')) || 0;
    var highestSupportedInt = parseInt((highestSupported || '').replace(/\./g, '').padEnd(6, '0')) || 0;
    
    if (highestSupportedInt > currentOsInt && highestSupportedInt > 0) {
        // Show warning label when not up to date
        var statusLabel = mr.label(currentOs, 'warning');
        cell.html(statusLabel);
    } else {
        cell.text(currentOs);
    }
}

