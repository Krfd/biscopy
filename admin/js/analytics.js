// For the proposal chart (Line Graph)
fetch("charts/proposal.php")
  .then((response) => response.json())
  .then((data) => {
    console.log("Fetched data:", data); // Log the entire fetched data

    // Check if the data is empty or not an array
    if (!Array.isArray(data) || data.length === 0) {
      console.warn(
        "No data received for proposal. Displaying placeholder chart."
      );

      // Check if this block is being entered
      console.log(
        "Data is empty or not an array. Proceeding to render placeholder chart..."
      );

      // Ensure this function is being called
      renderEmptyLineChart("proposal");
      return; // Exit the function early after rendering the empty chart
    }

    // Extracting month and total values
    const month = data.map((item) => item.month);
    const total = data.map((item) => item.total);

    // Debug: Check if the mappings are correct
    console.log("Mapped months:", month);
    console.log("Mapped totals:", total);

    const proposalChart = echarts.init(document.getElementById("proposal"));
    const currentYear = new Date().getFullYear();

    const options = {
      title: {
        text: `Monthly Proposed Branch as of ${currentYear}`,
        left: "center",
      },
      tooltip: {
        trigger: "axis",
      },
      xAxis: {
        type: "category",
        data: month,
      },
      yAxis: {
        type: "value",
        min: 0,
      },
      series: [
        {
          data: total,
          type: "line",
          smooth: true,
          lineStyle: {
            color: "rgba(54, 162, 235, 1)",
            width: 2,
          },
          areaStyle: {
            color: "rgba(54, 162, 235, 0.2)",
          },
        },
      ],
    };

    proposalChart.setOption(options);
    window.addEventListener("resize", function () {
      proposalChart.resize();
    });
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
    renderEmptyLineChart("proposal"); // Call line chart placeholder on error
  });

// For the proposal status chart (Bar Graph)
fetch("charts/proposal_status.php")
  .then((response) => response.json())
  .then((data) => {
    if (!Array.isArray(data) || data.length === 0) {
      console.warn(
        "No data received for proposal status. Displaying placeholder chart."
      );
      renderEmptyBarChart("proposal_status"); // Call bar chart placeholder
      return;
    }

    const status = data.map((item) => item.status);
    const count = data.map((item) => item.count);

    const proposalStatusChart = echarts.init(
      document.getElementById("proposal_status")
    );

    const options = {
      title: {
        text: "Proposal Status",
        left: "center",
      },
      tooltip: {
        trigger: "item",
      },
      xAxis: {
        type: "category",
        data: status,
        axisLabel: {
          rotate: 45,
        },
      },
      yAxis: {
        type: "value",
        min: 0,
      },
      series: [
        {
          data: count,
          type: "bar",
          itemStyle: {
            color: function (params) {
              const colors = ["#4caf50", "#ffb74d", "#fff176", "#f44336"];
              return colors[params.dataIndex % colors.length];
            },
          },
        },
      ],
    };

    proposalStatusChart.setOption(options);
    window.addEventListener("resize", function () {
      proposalStatusChart.resize();
    });
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
    renderEmptyBarChart("proposal_status"); // Call bar chart placeholder on error
  });

// For the ownership chart (Pie Chart)
fetch("charts/ownership.php")
  .then((response) => response.json())
  .then((data) => {
    if (!Array.isArray(data) || data.length === 0) {
      console.warn(
        "No data received for ownership. Displaying placeholder chart."
      );
      renderEmptyPieChart("status"); // Call pie chart placeholder
      return;
    }

    const total = data.map((item) => item.total);
    const proposals = data.map((item) => item.proposals);

    const statusChart = echarts.init(document.getElementById("status"));

    const options = {
      title: {
        text: "Branch Type",
        left: "center",
      },
      tooltip: {
        trigger: "item",
        formatter: "{a} <br/>{b}: {c} ({d}%)",
      },
      series: [
        {
          name: "Branch Type",
          type: "pie",
          radius: "50%",
          data: proposals.map((proposal, index) => ({
            value: total[index],
            name: proposal,
          })),
          label: {
            formatter: "{b}: {c} ({d}%)",
          },
        },
      ],
    };

    statusChart.setOption(options);
    window.addEventListener("resize", function () {
      statusChart.resize();
    });
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
    renderEmptyPieChart("status"); // Call pie chart placeholder on error
  });

// Function to render an empty Line Chart (for Proposal)
function renderEmptyLineChart(chartId) {
  console.log("Rendering empty line chart for", chartId); // Ensure this function is called
  const chartDom = document.getElementById(chartId);
  if (!chartDom) {
    console.error("Chart DOM element not found. Unable to render empty chart.");
    return;
  }

  const myLineChart = echarts.init(chartDom);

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
        type: "line",
        smooth: true,
        lineStyle: {
          color: "#ccc",
          width: 2,
        },
        areaStyle: {
          color: "rgba(204, 204, 204, 0.3)",
        },
      },
    ],
  };

  myLineChart.setOption(option);
}

// Function to render an empty Bar Chart (for Proposal Status)
function renderEmptyBarChart(chartId) {
  const chartDom = document.getElementById(chartId);
  if (!chartDom) return;

  const myChart = echarts.init(chartDom);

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

  myChart.setOption(option);
}

// Function to render an empty Pie Chart (for Ownership)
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
