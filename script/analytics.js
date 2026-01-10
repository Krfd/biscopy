function renderEmptyOverallChart(overallId) {
  const chartDom = document.getElementById(overallId);
  if (!chartDom) return;

  const overallChart = echarts.init(chartDom);

  const option = {
    title: {
      text: "No Data Available",
      left: "center",
    },
    tooltip: {
      trigger: "axis",
      formatter: function (params) {
        return `${params[0].name}: ${Math.round(params[0].value)}`; // Ensure the tooltip is rounded as well
      },
    },
    xAxis: {
      type: "category",
      data: ["No Data"],
    },
    yAxis: {
      type: "value",
      min: 0,
    },
    series: [
      {
        data: [0],
        type: "bar",
        itemStyle: {
          color: "#ccc", // Light gray for the empty bar
        },
      },
    ],
  };

  overallChart.setOption(option);
}

function renderEmptyMonthlyChart(monthlyId) {
  const chartDom = document.getElementById(monthlyId);
  if (!chartDom) return;

  const monthlyChart = echarts.init(chartDom);

  const option = {
    title: {
      text: "No Data Available",
      left: "center",
    },
    tooltip: {
      trigger: "item",
      formatter: "{a} <br/>{b}: {c} ({d}%)",
    },
    series: [
      {
        name: "No Data",
        type: "pie",
        radius: "50%",
        data: [{ value: 0, name: "No Data" }],
      },
    ],
  };

  monthlyChart.setOption(option);
}

function renderEmptyAnnualChart(annualId) {
  const chartDom = document.getElementById(annualId);
  if (!chartDom) return;

  const annualChart = echarts.init(chartDom);

  const option = {
    title: {
      text: "No Data Available",
      left: "center",
    },
    tooltip: {
      trigger: "axis",
      formatter: function (params) {
        return `${params[0].name}: ${Math.round(params[0].value)}`; // Ensure the tooltip is rounded as well
      },
    },
    xAxis: {
      type: "category",
      data: ["No Data"],
    },
    yAxis: {
      type: "value",
      min: 0,
    },
    series: [
      {
        data: [0],
        type: "bar",
        itemStyle: {
          color: "#ccc", // Light gray for the empty bar
        },
      },
    ],
  };

  annualChart.setOption(option);
}
