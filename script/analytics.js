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
      trigger: "axis",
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
