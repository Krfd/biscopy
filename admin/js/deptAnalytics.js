fetch("../charts/overallBar.php?user_id=" + dept_id)
  .then((response) => response.json())
  .then((data) => {
    console.log("Received Data:", data);

    if (!Array.isArray(data) || data.length === 0) {
      renderEmptyPieChart("overallBar");
      return;
    }

    const seriesData = data.map((branch) => ({
      name: branch.branch,
      value: branch.task_count,
      percentage: branch.percentage,
      average: branch.average_status,
    }));

    const chart = echarts.init(document.getElementById("overallBar"));

    const options = {
      title: {
        text: "Total Tasks by Branch",
        left: "center",
      },
      tooltip: {
        trigger: "item",
        formatter: (params) =>
          `${params.name}<br>` +
          `Total Tasks: ${params.value}<br>` +
          // `Percentage: ${params.data.percentage}%`,
          `Average: ${params.data.average}%`,
      },
      series: [
        {
          name: "Tasks by Branch",
          type: "pie",
          radius: ["40%", "70%"],
          label: {
            formatter: "{b}: {c} ({d}%)",
          },
          data: seriesData,
        },
      ],
    };

    chart.setOption(options);
    window.addEventListener("resize", () => chart.resize());
  })
  .catch((err) => {
    console.error("Error:", err);
    renderEmptyPieChart("overallBar");
  });

// Function to render an empty pie chart if no data is available
function renderEmptyPieChart(chartId) {
  const chartDom = document.getElementById(chartId);
  if (!chartDom) return;

  const myChart = echarts.init(chartDom);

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

  myChart.setOption(option);
}

// LINE CHART

fetch("../charts/overallLine.php?user_id=" + dept_id)
  .then((res) => res.json())
  .then((data) => {
    if (!Array.isArray(data) || data.length === 0) {
      renderEmptyLineChart("overallLine");
      return;
    }

    const branches = data.map((d) => d.branch);
    const averages = data.map((d) => parseFloat(d.average_status));

    const chart = echarts.init(document.getElementById("overallLine"));

    const options = {
      title: { text: "Average Task Status by Branch", left: "center" },
      tooltip: {
        trigger: "axis",
        formatter: (params) => {
          const p = params[0];
          return `${p.axisValue}<br>Average Status: ${p.data}%`;
        },
      },
      xAxis: {
        type: "category",
        data: branches,
        name: "Branch",
      },
      yAxis: {
        type: "value",
        name: "Average Status",
        min: 0,
        max: 100,
      },
      series: [
        {
          name: "Average Status",
          type: "line",
          data: averages,
          smooth: true,
          label: { show: true, formatter: "{c}%" },
        },
      ],
    };

    chart.setOption(options);
    window.addEventListener("resize", () => chart.resize());
  })
  .catch((err) => {
    console.error("Error:", err);
    renderEmptyLineChart("overallLine");
  });

// Empty line chart function
function renderEmptyLineChart(chartId) {
  const chartDom = document.getElementById(chartId);
  if (!chartDom) return;

  const myChart = echarts.init(chartDom);
  const option = {
    title: { text: "No Data Available", left: "center" },
    xAxis: { type: "category", data: [] },
    yAxis: { type: "value", min: 0, max: 100 },
    series: [{ type: "line", data: [] }],
  };
  myChart.setOption(option);
}
