// currently sale
var currentSalesOptions = {
        series: [],
        chart: {
                type: "bar",
                height: 312,
                stacked: true,
                toolbar: {
                show: false,
                },
                dropShadow: {
                enabled: true,
                top: 8,
                left: 0,
                blur: 8,
                color: "#7064F5",
                opacity: 0.1,
                },
        },
        plotOptions: {
                bar: {
                horizontal: false,
                columnWidth: "20%",
                borderRadius: 0,
                },
        },
        grid: {
                borderColor: "var(--chart-border)",
                yaxis: {
                lines: {
                show: true,
                },
                },
        },
        dataLabels: {
                enabled: false,
        },
        stroke: {
                width: 2,
                dashArray: 0,
                lineCap: "butt",
                colors: "#fff",
        },
        fill: {
                opacity: 1,
        },
        legend: {
                show: false,
        },
        states: {
                hover: {
                filter: {
                type: "darken",
                value: 1,
                },
                },
        },
        colors: [CubaAdminConfig.primary, "#AAAFCB"],
        yaxis: {
                tickAmount: 3,
                labels: {
                show: true,
                style: {
                fontFamily: "Rubik, sans-serif",
                },
                },
                axisBorder: {
                show: false,
                },
                axisTicks: {
                show: false,
                },
        },
        xaxis: {
                categories: [],
                labels: {
                style: {
                fontFamily: "Rubik, sans-serif",
                },
                },
                axisBorder: {
                show: false,
                },
                axisTicks: {
                show: false,
                },
        },
        yaxis: {
                labels: {
                formatter: function (value) {
                return value + "k";
                },
                style: {
                fontFamily: "Rubik, sans-serif",
                fontWeight: 400,
                colors: "#52526C",
                fontSize: 12,
                },
                },
        },
        responsive: [
                {
                breakpoint: 1400,
                options: {
                chart: {
                height: 310,
                },
                },
                },
                {
                breakpoint: 1200,
                options: {
                chart: {
                height: 280,
                },
                },
                },
                {
                breakpoint: 767,
                options: {
                plotOptions: {
                bar: {
                        columnWidth: "15px",
                },
                },
                yaxis: {
                labels: {
                        show: false,
                },
                },
                },
                },
                {
                breakpoint: 576,
                options: {
                plotOptions: {
                bar: {
                        columnWidth: "8px",
                },
                },
                },
                },
                {
                breakpoint: 400,
                options: {
                plotOptions: {
                bar: {
                        columnWidth: "6px",
                },
                },
                },
                },
        ],
};

var visitorUserOptions = {
        series: [],
        chart: {
                height: 160,
                type: "line",
                stacked: true,
                offsetY: -10,
                toolbar: {
                        show: false,
                },
        },
        colors: ["#7366FF"],
        stroke: {
                width: 3,
                curve: "smooth",
        },
        xaxis: {
                lines: {
                show: true,
                },
                type: "category",
                categories: [],
                labels: {
                style: {
                fontFamily: "Rubik, sans-serif",
                fontWeight: 500,
                colors: "#8D8D8D",
                },
                },
                axisTicks: {
                show: false,
                },
                axisBorder: {
                show: false,
                },
        },
        grid: {
          show: true,
          borderColor: "var(--chart-dashed-border)",
          strokeDashArray: 3,
          position: "back",
          xaxis: {
            lines: {
              show: true,
            },
          },
          yaxis: {
            lines: {
              show: false,
            },
          },
        },
        fill: {
          type: "gradient",
          gradient: {
            shade: "dark",
            gradientToColors: ["#7366FF"],
            shadeIntensity: 1,
            type: "horizontal",
            opacityFrom: 1,
            opacityTo: 1,
            colorStops: [
              {
                offset: 0,
                color: "#48A3D7",
                opacity: 1,
              },
              {
                offset: 100,
                color: "#7366FF",
                opacity: 1,
              },
            ],
          },
        },
        yaxis: {
          labels: {
            show: false,
          },
        },
        responsive: [
          {
            breakpoint: 1400,
            options: {
              chart: {
                height: 310,
                offsetY: 0,
              },
            },
          },
          {
            breakpoint: 1345,
            options: {
              chart: {
                height: 300,
                offsetY: 0,
              },
            },
          },
          {
            breakpoint: 1248,
            options: {
              chart: {
                height: 300,
                offsetY: 0,
              },
            },
          },
    
          {
            breakpoint: 1200,
            options: {
              chart: {
                height: 130,
                offsetY: -20,
              },
            },
          },
          {
            breakpoint: 792,
            options: {
              chart: {
                offsetY: 0,
              },
            },
          },
          {
            breakpoint: 576,
            options: {
              chart: {
                height: 150,
                offsetY: -20,
              },
            },
          },
          {
            breakpoint: 389,
            options: {
              chart: {
                offsetY: 0,
              },
            },
          },
        ],
};

var monthlyTargetOptions = {
    series: [],
    chart: {
      type: "radialBar",
      height: 320,
      offsetY: -20,
      sparkline: {
        enabled: true,
      },
    },
    plotOptions: {
      radialBar: {
        hollow: {
          size: "65%",
        },
        startAngle: -90,
        endAngle: 90,
        track: {
          background: "#d7e2e9",
          strokeWidth: "97%",
          margin: 5,
          dropShadow: {
            enabled: true,
            top: 2,
            left: 0,
            color: "#999",
            opacity: 1,
            blur: 2,
          },
        },
        dataLabels: {
          name: {
            show: true,
            offsetY: -10,
          },
          value: {
            show: true,
            offsetY: -50,
            fontSize: "18px",
            fontWeight: "600",
            color: "#2F2F3B",
          },
          total: {
            show: true,
            label: "+60%",
            color: CubaAdminConfig.primary,
            fontSize: "14px",
            fontFamily: "Rubik, sans-serif",
            fontWeight: 400,
            formatter: function () {
              return "89%";
            },
          },
        },
      },
    },
    grid: {
      padding: {
        top: -10,
      },
    },
    fill: {
      type: "gradient",
      gradient: {
        shade: "dark",
        shadeIntensity: 0.4,
        inverseColors: false,
        opacityFrom: 1,
        opacityTo: 1,
        stops: [100],
        colorStops: [
          {
            offset: 0,
            color: "#7366FF",
            opacity: 1,
          },
        ],
      },
    },
    labels: ["Average Results"],
    responsive: [
      {
        breakpoint: 1591,
        options: {
          chart: {
            height: 270,
          },
        },
      },
      {
        breakpoint: 1426,
        options: {
          chart: {
            height: 240,
          },
        },
      },
      {
        breakpoint: 1331,
        options: {
          chart: {
            height: 210,
          },
          plotOptions: {
            radialBar: {
              dataLabels: {
                value: {
                  fontSize: "16px",
                },
                total: {
                  fontSize: "13px",
                },
              },
            },
          },
        },
      },
      {
        breakpoint: 1233,
        options: {
          chart: {
            height: 200,
          },
        },
      },
      {
        breakpoint: 768,
        options: {
          chart: {
            height: 250,
          },
        },
      },
    ],
  };

  var saleReportOptions = {
        series: [],
        chart: {
          height: 295,
          type: "line",
          stacked: false,
          toolbar: {
            show: false,
          },
          dropShadow: {
            enabled: true,
            enabledOnSeries: [2],
            top: 10,
            left: 0,
            blur: 4,
            color: "#7366FF",
            opacity: 0.2,
          },
        },
        stroke: {
          width: [0, 2, 3],
          curve: "smooth",
          dashArray: [0, 8, 0],
        },
        plotOptions: {
          bar: {
            columnWidth: "30%",
          },
        },
        colors: ["var(--chart-progress-light)", "#ffb829", "#7366FF"],
        fill: {
          type: "solid",
          gradient: {
            shade: "dark",
            type: "vertical",
            opacityFrom: 1,
            opacityTo: 1,
            stops: [0, 100],
          },
        },
        grid: {
          borderColor: "var(--chart-border)",
          yaxis: {
            lines: {
              show: true,
            },
          },
        },
        legend: {
          show: false,
        },
        markers: {
          size: 0,
        },
        xaxis: {
          categories: [],
          labels: {
            style: {
              fontFamily: "Rubik, sans-serif",
              colors: ["#52526c"],
            },
          },
          axisBorder: {
            show: false,
          },
          axisTicks: {
            show: false,
          },
        },
        yaxis: {
          title: {
            text: "Points",
          },
          min: 0,
          title: {
            text: undefined,
          },
        },
        responsive: [
          {
            breakpoint: 1870,
            options: {
              chart: {
                height: 300,
              },
            },
          },
          {
            breakpoint: 1350,
            options: {
              chart: {
                height: 310,
              },
            },
          },
          {
            breakpoint: 1250,
            options: {
              chart: {
                height: 300,
              },
            },
          },
          {
            breakpoint: 486,
            options: {
              xaxis: {
                tickAmount: 4,
              },
            },
          },
        ],
      };

