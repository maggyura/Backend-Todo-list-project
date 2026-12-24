document.querySelectorAll('.chart').forEach(function (chart) {
    const bars = chart.querySelectorAll('.bar');
    let max = 1;

    bars.forEach(function (bar) {
        max = Math.max(max, Number(bar.dataset.total));
    });

    bars.forEach(function (bar) {
        bar.style.width = Number(bar.dataset.total) / max * 100 + '%';
    });
});
