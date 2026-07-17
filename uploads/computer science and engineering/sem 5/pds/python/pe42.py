import matplotlib.pyplot as plt

# Data for the line chart
x = [1, 2, 3, 4, 5]
y = [2, 4, 1, 5, 3]

# Create the 2D line chart
plt.plot(x, y, label='Sample Line')

# Add labels and title
plt.xlabel('X-axis Label')
plt.ylabel('Y-axis Label')
plt.title('2D Line Chart with Annotations and Legend')

# Add annotations
plt.annotate('Peak', xy=(4, 5), xytext=(4.5, 4.8),
             arrowprops=dict(facecolor='black', shrink=0.05))
plt.annotate('Valley', xy=(3, 1), xytext=(3.5, 1.5),
             arrowprops=dict(facecolor='red', shrink=0.05))

# Display the legend
plt.legend()

# Optional: Add a grid
plt.grid(True)

# Show the plot
plt.show()
